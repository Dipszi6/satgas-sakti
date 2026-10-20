<?php

namespace Database\Seeders;

use App\Models\ArtikelKb;
use App\Models\User;
use Illuminate\Database\Seeder;

class ArtikelSeeder extends Seeder
{
    public function run(): void
    {
        $penulis = User::where('role', 'petugas')->value('id');

        $data = [
            [
                'Panduan Pelaporan Kekerasan',
                'Panduan',
                'published',
                "Langkah awal membuat laporan di Satgas Sakti.\n\n1. Pilih metode pelaporan: dengan kontak atau anonim.\n2. Isi detail kejadian dengan jelas dan berurutan.\n3. Lampirkan bukti pendukung jika ada.\n4. Simpan Ticket ID dan PIN untuk memantau perkembangan laporan."
            ],
            [
                'Mengenali Bentuk Perundungan',
                'Edukasi',
                'published',
                "Perundungan dapat berbentuk verbal, fisik, maupun daring. Contohnya ejekan berulang, pengucilan, ancaman, atau penyebaran konten yang mempermalukan seseorang. Jika kamu mengalami atau melihatnya, kamu dapat melaporkannya melalui portal ini."
            ],
            [
                'Kontak Bantuan dan Pendampingan',
                'Layanan',
                'published',
                "Satgas PPKS kampus menyediakan layanan pendampingan bagi korban, mencakup pendampingan psikologis, hukum, dan administrasi. Hubungi layanan resmi Satgas untuk informasi lebih lanjut."
            ],
            [
                'Menjaga Privasi Saat Melapor',
                'Privasi',
                'draft',
                "Tips menjaga keamanan informasi pribadi: hindari mencantumkan data yang tidak diperlukan, simpan Ticket ID dan PIN di tempat aman, dan jangan bagikan PIN kepada siapa pun."
            ],
            [
                'Prosedur Tindak Lanjut Laporan',
                'Prosedur',
                'published',
                "Setelah laporan diterima, petugas memeriksa kelengkapan informasi, melakukan verifikasi, kemudian melanjutkan ke penanganan dan tindak lanjut sesuai prosedur. Status laporan dapat dipantau melalui halaman Lacak Laporan."
            ],
            [
                'Layanan ChatBot AI kini tersedia',
                'Pengumuman',
                'published',
                "Satgas Sakti kini menyediakan Chatbot AI untuk menjawab pertanyaan awal seputar prosedur pelaporan dan layanan pendampingan. Chatbot tidak menggantikan petugas dan tidak menerima laporan."
            ],
            [
                'Sosialisasi pencegahan kekerasan seksual',
                'Berita',
                'published',
                "Satgas PPKS mengadakan sosialisasi pencegahan kekerasan seksual bagi mahasiswa baru untuk meningkatkan pemahaman tentang bentuk kekerasan dan cara melapor yang aman."
            ],
            [
                'Mencari Dukungan dan Pendampingan',
                'Pendampingan',
                'published',
                "Pilihan layanan bantuan yang tersedia: konseling psikologis, bantuan hukum, dan pendampingan administrasi. Kamu dapat mengajukan permohonan pendampingan melalui petugas."
            ],
            [
                'Memahami Hak Pelapor',
                'Edukasi',
                'draft',
                "Setiap pelapor berhak atas kerahasiaan identitas, perlakuan tanpa diskriminasi, dan informasi mengenai perkembangan penanganan laporannya."
            ],
            [
                'Cara Melacak Status Laporan',
                'Panduan',
                'published',
                "Buka halaman Lacak Laporan, masukkan Ticket ID dan PIN, lalu lihat status serta riwayat penanganan laporanmu."
            ],
        ];

        foreach ($data as $i => [$judul, $kategori, $status, $isi]) {
            $waktu = now()->subDays($i * 2 + 1);

            $a = new ArtikelKb(['judul' => $judul, 'kategori' => $kategori, 'isi' => $isi]);
            $a->slug = ArtikelKb::buatSlug($judul);
            $a->ringkasan = ArtikelKb::buatRingkasan($isi);
            $a->status = $status;
            $a->penulis_id = $penulis;
            $a->published_at = $status === 'published' ? $waktu : null;
            $a->created_at = $waktu;
            $a->updated_at = $waktu;
            $a->save();
        }
    }
}