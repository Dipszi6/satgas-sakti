<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Laporan;
use App\Models\LaporanBukti;
use App\Models\PesanLaporan;
use App\Models\RiwayatStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class LaporanController extends Controller
{
    private const MIME_PRATINJAU = [
        'image/jpeg'      => 'jpg',
        'image/png'       => 'png',
        'application/pdf' => 'pdf',
    ];
    public function index(Request $request)
    {
        $filter = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(Laporan::STATUS)],
            'kategori' => ['nullable', Rule::in(config('satgas.kategori'))],
        ]);

        $laporan = Laporan::filter($filter)
            ->orderByDesc('id')
            ->paginate(8)
            ->withQueryString();

        return view('petugas.laporan.index', compact('laporan', 'filter'));
    }

    public function show(Laporan $laporan)
    {
        $laporan->load(['bukti', 'riwayat.user', 'caseNotes.user', 'pesan', 'petugas']);

        $sudahDicatat = AuditLog::where('aksi', 'laporan_dilihat')
            ->where('laporan_id', $laporan->id)
            ->where('user_id', auth()->id())
            ->where('created_at', '>=', now()->subMinutes(10))
            ->exists();

        if (!$sudahDicatat) {
            AuditLog::catat('laporan_dilihat', $laporan->id);
        }

        return response()
            ->view('petugas.laporan.show', compact('laporan'))
            ->header('Cache-Control', 'no-store');
    }

    public function ubahStatus(Request $request, Laporan $laporan)
    {
        $data = $request->validateWithBag('status', [
            'status' => ['required', Rule::in(Laporan::STATUS)],
            'keterangan' => ['nullable', 'string', 'max:200'],
        ]);

        $berhasil = DB::transaction(function () use ($laporan, $data) {
            $terkini = Laporan::lockForUpdate()->findOrFail($laporan->id);

            if (!$terkini->bisaPindahKe($data['status'])) {
                return false;
            }

            $lama = $terkini->status;

            $terkini->status = $data['status'];
            if ($terkini->petugas_id === null) {
                $terkini->petugas_id = auth()->id();
            }
            if ($data['status'] === 'selesai') {
                $terkini->selesai_at = now();
            }
            $terkini->save();

            RiwayatStatus::create([
                'laporan_id' => $terkini->id,
                'status_dari' => $lama,
                'status_ke' => $data['status'],
                'user_id' => auth()->id(),
                'keterangan' => $data['keterangan'] ?? null,
            ]);

            AuditLog::catat('status_diubah', $terkini->id, null, ['dari' => $lama, 'ke' => $data['status']]);

            return true;
        });

        if (!$berhasil) {
            return back()->withErrors(
                ['status' => 'Perubahan status tidak diizinkan dari status saat ini.'],
                'status'
            );
        }

        return redirect()->route('petugas.laporan.show', $laporan)->with('sukses', 'Status laporan diperbarui.');
    }

    public function ubahUrgensi(Request $request, Laporan $laporan)
    {
        $data = $request->validateWithBag('urgensi', [
            'urgensi' => ['required', Rule::in(Laporan::URGENSI)],
        ]);

        $lama = $laporan->urgensi;

        $laporan->urgensi = $data['urgensi'];
        $laporan->save();

        AuditLog::catat('urgensi_diubah', $laporan->id, null, ['dari' => $lama, 'ke' => $data['urgensi']]);

        return redirect()->route('petugas.laporan.show', $laporan)->with('sukses', 'Tingkat urgensi diperbarui.');
    }

    public function tambahCatatan(Request $request, Laporan $laporan)
    {
        abort_if($laporan->dianonimkan_at, 403, 'Laporan ini sudah dianonimkan.');

        $data = $request->validateWithBag('catatan', [
            'catatan' => ['required', 'string', 'max:5000'],
        ]);

        $laporan->caseNotes()->create([
            'user_id' => auth()->id(),
            'isi' => $data['catatan'],
        ]);

        AuditLog::catat('catatan_ditambah', $laporan->id);

        return redirect()->route('petugas.laporan.show', $laporan)->with('sukses', 'Catatan internal disimpan.');
    }

    public function kirimPesan(Request $request, Laporan $laporan)
    {
        abort_if($laporan->dianonimkan_at, 403, 'Laporan ini sudah dianonimkan.');

        $data = $request->validateWithBag('pesan', [
            'pesan' => ['required', 'string', 'max:2000'],
        ]);

        PesanLaporan::create([
            'laporan_id' => $laporan->id,
            'pengirim' => 'petugas',
            'user_id' => auth()->id(),
            'isi' => $data['pesan'],
        ]);

        AuditLog::catat('pesan_dikirim', $laporan->id);

        return redirect()->route('petugas.laporan.show', $laporan)->with('sukses', 'Informasi dikirim ke pelapor.');
    }

    public function resetPin(Laporan $laporan)
    {
        abort_unless($laporan->bisaResetPin(), 403);

        $pin = $laporan->resetPin();

        AuditLog::catat('pin_direset', $laporan->id);

        return redirect()->route('petugas.laporan.show', $laporan)->with('pin_baru', $pin);
    }

    public function unduhBukti(Laporan $laporan, LaporanBukti $bukti)
    {
        abort_unless($bukti->laporan_id === $laporan->id, 404);

        $disk = Storage::disk('local');
        abort_unless($disk->exists($bukti->path), 404);

        $isi = Crypt::decryptString($disk->get($bukti->path));

        AuditLog::catat('bukti_diunduh', $laporan->id, $bukti->nama_asli);

        return response()->streamDownload(
            function () use ($isi) {
                echo $isi;
            },
            basename($bukti->nama_asli),
            ['Content-Type' => $bukti->mime, 'X-Content-Type-Options' => 'nosniff']
        );
    }

    public function lihatBukti(Laporan $laporan, LaporanBukti $bukti)
{
    abort_unless($bukti->laporan_id === $laporan->id, 404);

    abort_unless(isset(self::MIME_PRATINJAU[$bukti->mime]), 415);

    $disk = Storage::disk('local');
    abort_unless($disk->exists($bukti->path), 404);

    $isi = Crypt::decryptString($disk->get($bukti->path));

    $sudahDicatat = AuditLog::where('aksi', 'bukti_dilihat')
        ->where('laporan_id', $laporan->id)
        ->where('user_id', auth()->id())
        ->where('created_at', '>=', now()->subMinutes(10))
        ->exists();

    if (! $sudahDicatat) {
        AuditLog::catat('bukti_dilihat', $laporan->id);
    }

    return response($isi, 200, [
        'Content-Type'           => $bukti->mime,
        'Content-Disposition'    => 'inline; filename="bukti.'.self::MIME_PRATINJAU[$bukti->mime].'"',
        'X-Content-Type-Options' => 'nosniff',
        'Cache-Control'          => 'private, no-store',
    ]);
}
}
