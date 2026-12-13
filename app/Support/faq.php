<?php

namespace App\Support;

use Illuminate\Support\Str;

class Faq
{
    public static function kelompok(): array
    {
        return ['Umum', 'Membuat Laporan', 'Tiket & Pelacakan', 'Privasi & Keamanan', 'Bantuan & Darurat'];
    }

    public static function daftar(): array
    {
        $tel     = config('satgas.kontak.telepon');
        $email   = config('satgas.kontak.email');
        $retensi = (int) config('satgas.retensi_bulan', 12);
        $buat    = route('laporan.create');
        $lacak   = route('laporan.lacak');
        $info    = route('informasi.index');
        $bot     = route('chatbot');

        return [
            // ---------------- Umum ----------------
            [
                'k' => 'Umum',
                'q' => 'Apa itu Satgas Sakti?',
                'a' => "Satgas Sakti adalah portal pelaporan dan pendampingan untuk Pencegahan dan Penanganan Kekerasan Seksual (PPKS) di lingkungan kampus. Melalui portal ini kamu dapat membuat laporan, memantau perkembangannya, membaca informasi dan panduan, serta bertanya kepada Chatbot AI."
            ],

            [
                'k' => 'Umum',
                'q' => 'Apakah saya perlu membuat akun untuk melapor?',
                'a' => "**Tidak.** Pelapor tidak perlu mendaftar atau masuk. Laporan dipantau memakai Ticket ID dan PIN yang kamu terima setelah laporan terkirim. Halaman login hanya untuk petugas dan Ketua Satgas."
            ],

            [
                'k' => 'Umum',
                'q' => 'Apa yang bisa dilakukan Chatbot AI?',
                'a' => "Chatbot menjawab pertanyaan awal seputar PPKS, prosedur pelaporan, dan layanan bantuan. Jawabannya hanya berdasarkan artikel resmi di [Pusat Informasi]({$info}), dan sumbernya ditampilkan.\n\nChatbot **tidak menerima laporan**, tidak memberi saran hukum, tidak menilai kasus, dan tidak menggantikan petugas. Percakapan tidak disimpan. Hindari menuliskan nama, nomor telepon, atau data pribadi di dalamnya. [Coba Chatbot AI]({$bot})."
            ],

            // ---------------- Membuat Laporan ----------------
            [
                'k' => 'Membuat Laporan',
                'q' => 'Bagaimana cara membuat laporan?',
                'a' => "1. Klik [Buat Laporan]({$buat}) dan pilih metode: **Dengan Kontak** atau **Anonim**.\n2. Jika memilih Dengan Kontak, isi nama dan nomor WhatsApp atau telepon (email boleh dikosongkan).\n3. Isi kategori, subjek, waktu kejadian, dan kronologi. Lampirkan bukti jika ada.\n4. Setujui pemrosesan data, lalu kirim.\n5. Simpan **Ticket ID** dan **PIN** yang muncul di halaman konfirmasi."
            ],

            [
                'k' => 'Membuat Laporan',
                'q' => 'Apa bedanya laporan anonim dan laporan dengan kontak?',
                'a' => "**Anonim:** kamu tidak mengisi nama atau kontak apa pun. Kamu tetap dapat memantau laporan dan melengkapinya lewat Ticket ID dan PIN, tetapi petugas tidak bisa menghubungimu di luar portal.\n\n**Dengan Kontak:** kamu menyertakan nama dan nomor telepon agar petugas dapat menghubungimu bila diperlukan. Kontak ini hanya dapat dilihat petugas penanganan dan bersifat rahasia."
            ],

            [
                'k' => 'Membuat Laporan',
                'q' => 'Bukti apa yang dapat dilampirkan?',
                'a' => "Kamu dapat melampirkan hingga **5 berkas** berformat **JPG, PNG, atau PDF**, masing-masing maksimal **5 MB**. Bukti bersifat opsional. Pastikan berkas relevan dan hindari mencantumkan data pribadi yang tidak diperlukan."
            ],

            [
                'k' => 'Membuat Laporan',
                'q' => 'Saya belum yakin apa yang saya alami termasuk kekerasan seksual. Tetap boleh melapor?',
                'a' => "Boleh. Kamu tidak perlu memastikan sendiri bentuk atau kategorinya. Ceritakan apa yang terjadi dengan bahasamu sendiri, dan petugas Satgas yang akan memeriksanya. Kamu juga dapat membaca [Pusat Informasi]({$info}) atau bertanya ke [Chatbot AI]({$bot}) lebih dulu."
            ],

            // ---------------- Tiket & Pelacakan ----------------
            [
                'k' => 'Tiket & Pelacakan',
                'q' => 'Apa itu Ticket ID dan PIN?',
                'a' => "Keduanya adalah \"kunci\" laporanmu. **Ticket ID** berformat `SS-` diikuti 16 karakter, sedangkan **PIN** terdiri dari 6 angka.\n\nPIN hanya ditampilkan **satu kali** di halaman konfirmasi dan disimpan dalam bentuk terenkripsi satu arah, sehingga petugas pun tidak dapat melihatnya. Simpan keduanya, misalnya dengan tombol Salin atau Unduh di halaman konfirmasi."
            ],

            [
                'k' => 'Tiket & Pelacakan',
                'q' => 'Bagaimana cara memantau laporan saya?',
                'a' => "Buka halaman [Lacak Laporan]({$lacak}), masukkan Ticket ID dan PIN, lalu kamu dapat melihat status terkini, riwayat penanganan, dan informasi dari petugas.\n\nDemi keamanan, setelah **5 kali salah memasukkan PIN** pelacakan untuk tiket itu dikunci selama 15 menit."
            ],

            [
                'k' => 'Tiket & Pelacakan',
                'q' => 'Saya lupa atau kehilangan PIN dan Ticket ID. Apa yang harus dilakukan?',
                'a' => "**Laporan anonim:** PIN tidak dapat dipulihkan, karena sistem sengaja tidak menyimpan identitas yang bisa membuktikan bahwa kamu pemilik laporan. Kamu dapat membuat laporan baru.\n\n**Laporan dengan kontak:** hubungi layanan Satgas ({$tel} atau {$email}). Setelah identitasmu diverifikasi lewat kontak yang kamu berikan, petugas dapat membuatkan PIN baru."
            ],

            [
                'k' => 'Tiket & Pelacakan',
                'q' => 'Apa arti setiap status laporan?',
                'a' => "- **Diterima:** laporan sudah masuk ke sistem.\n- **Perlu Dilengkapi:** petugas membutuhkan informasi tambahan darimu.\n- **Terverifikasi:** kelengkapan informasi sudah diperiksa.\n- **Dalam Penanganan:** laporan sedang ditelaah petugas.\n- **Tindak Lanjut:** penanganan dilanjutkan sesuai prosedur.\n- **Selesai:** penanganan laporan telah dinyatakan selesai."
            ],

            [
                'k' => 'Tiket & Pelacakan',
                'q' => 'Status laporan saya "Perlu Dilengkapi". Apa yang harus saya lakukan?',
                'a' => "Buka [Lacak Laporan]({$lacak}) dan baca pesan petugas pada kotak **Informasi Petugas**. Lalu isi kartu **Lengkapi Laporan** dengan informasi atau berkas tambahan. Setelah dikirim, status kembali ke Diterima dan petugas akan memeriksanya lagi."
            ],

            [
                'k' => 'Tiket & Pelacakan',
                'q' => 'Berapa lama laporan saya diproses?',
                'a' => "Lamanya penanganan bergantung pada kelengkapan informasi dan kompleksitas kasus, sehingga tidak ada waktu yang sama untuk setiap laporan. Perkembangannya selalu dapat dipantau di [Lacak Laporan]({$lacak}). Jika perlu kepastian, hubungi Satgas di {$tel}."
            ],

            // ---------------- Privasi & Keamanan ----------------
            [
                'k' => 'Privasi & Keamanan',
                'q' => 'Siapa saja yang dapat melihat laporan saya?',
                'a' => "Isi laporan (kronologi, kontak, dan bukti) hanya dapat dibuka oleh **petugas Satgas** yang berwenang menanganinya, setelah mereka masuk dengan akun resmi. Ketua Satgas hanya melihat ringkasan dan status untuk keperluan pemantauan. Setiap akses ke data laporan tercatat dalam riwayat aktivitas sistem."
            ],

            [
                'k' => 'Privasi & Keamanan',
                'q' => 'Bagaimana data saya diamankan?',
                'a' => "Kronologi, kontak, dan pesan disimpan dalam bentuk **terenkripsi**, begitu pula berkas bukti. Pada laporan anonim, sistem tidak menyimpan alamat IP maupun informasi perangkat pelapor di basis data aplikasi."
            ],

            [
                'k' => 'Privasi & Keamanan',
                'q' => 'Berapa lama data saya disimpan?',
                'a' => "Data pribadi pada laporan yang sudah selesai dianonimkan secara otomatis **{$retensi} bulan** setelah laporan dinyatakan selesai. Kontak, kronologi, bukti, dan percakapan dihapus atau disamarkan, sedangkan data umum seperti kategori dan status dipertahankan untuk statistik tanpa identitas."
            ],

            [
                'k' => 'Privasi & Keamanan',
                'q' => 'Apa fungsi tombol Quick Exit?',
                'a' => "Tombol **Quick Exit** di pojok kanan bawah halaman langsung memindahkanmu ke situs lain yang netral. Gunakan jika ada orang yang mendekat saat kamu membuka portal. Setelah dipakai, tombol Kembali tidak membawa kembali ke halaman sebelumnya.\n\nUntuk perlindungan tambahan, gunakan jendela penyamaran dan hapus berkas tiket (.txt) dari perangkat yang dipakai bersama."
            ],

            // ---------------- Bantuan & Darurat ----------------
            [
                'k' => 'Bantuan & Darurat',
                'q' => 'Saya sedang dalam bahaya sekarang. Siapa yang harus dihubungi?',
                'a' => "Portal ini **bukan layanan darurat**. Jika kamu atau orang lain dalam bahaya, segera menuju tempat yang aman dan hubungi:\n\n- **Polisi: 110**\n- **Layanan darurat: 112**\n- **SAPA 129** (KemenPPPA, untuk perempuan dan anak korban kekerasan): telepon 129 atau WhatsApp 08111-129-129\n- **Satgas PPKS kampus:** {$tel}"
            ],

            [
                'k' => 'Bantuan & Darurat',
                'q' => 'Bagaimana cara mendapatkan pendampingan?',
                'a' => "Satgas PPKS menyediakan layanan pendampingan, termasuk pendampingan psikologis, hukum, dan administrasi. Untuk informasi dan permohonan, hubungi layanan resmi Satgas di {$tel} atau {$email}. Jika kamu melapor dengan kontak, petugas juga dapat menghubungimu."
            ],

            [
                'k' => 'Bantuan & Darurat',
                'q' => 'Ke mana saya bisa bertanya hal lain?',
                'a' => "Baca artikel di [Pusat Informasi]({$info}), tanyakan ke [Chatbot AI]({$bot}), atau hubungi Satgas PPKS di {$tel} dan {$email}."
            ],
        ];
    }

    public static function html(string $markdown): string
    {
        $html = Str::markdown($markdown, [
            'html_input'         => 'strip',
            'allow_unsafe_links' => false,
        ]);

        return preg_replace('/<img\b[^>]*>/i', '', $html);
    }
}
