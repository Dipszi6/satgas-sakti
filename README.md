# 🛡️ Satgas Sakti - Portal Pelaporan & Pendampingan PPKS

**Satgas Sakti** adalah Portal Pelaporan dan Pendampingan Pencegahan dan Penanganan Kekerasan Seksual (PPKS) di lingkungan perguruan tinggi berbasis framework **Laravel 13** yang diintegrasikan dengan kecerdasan buatan (**Artificial Intelligence / AI Gemini**)[cite: 1].

Aplikasi ini dikembangkan untuk menyediakan mekanisme pelaporan yang terstruktur, aman, dan dapat dilakukan secara anonim maupun terautentikasi, dilengkapi pelacakan status (Ticket ID & PIN), permohonan pendampingan, serta Chatbot Informasi AI berbasis Knowledge Base terverifikasi[cite: 1].

---

## 📌 Latar Belakang & Regulasi

Kekerasan seksual di lingkungan perguruan tinggi menghadapi berbagai tantangan, seperti stigma, keterbatasan sumber daya, lambatnya respons institusi, dan ketimpangan relasi kuasa[cite: 1]. Berdasarkan data Kemendikbud/Komnas Perempuan (2024), terdapat 284 kasus kekerasan di perguruan tinggi (2021–Februari 2024), dengan 128 di antaranya merupakan kekerasan seksual[cite: 1].

Sistem ini dikembangkan mengacu pada:
* **Permendikbudristek Nomor 55 Tahun 2024** tentang Pencegahan dan Penanganan Kekerasan di Lingkungan Perguruan Tinggi[cite: 1].
* **UU No. 27 Tahun 2022** tentang Pelindungan Data Pribadi (UU PDP)[cite: 1].

---

## ✨ Fitur Utama

### 🏢 1. Pelapor / Mahasiswa (Pengguna Publik & Terautentikasi)
* **Pelaporan Fleksibel:** Mengirimkan laporan secara Anonim (tanpa akun) atau Terautentikasi (menggunakan akun mahasiswa terverifikasi)[cite: 1].
* **Pelacakan Anonim:** Memantau perkembangan laporan menggunakan Ticket ID (16 karakter alfanumerik) & PIN (6 digit)[cite: 1].
* **Komunikasi Dua Arah:** Saluran interaksi rahasia antara pelapor anonim dan Tim Satgas PPKS[cite: 1].
* **Permohonan Pendampingan:** Pengajuan bantuan psikologis, hukum, atau administrasi[cite: 1].
* **Lampiran Bukti:** Pengunggahan berkas bukti (JPG, PNG, PDF maks. 5MB) dengan enkripsi privat[cite: 1].
* **Chatbot Informasi AI:** Asisten AI cerdas untuk konsultasi alur PPKS dan hak-hak pelapor[cite: 1].
* **Quick Exit:** Tombol darurat di halaman publik untuk mengalihkan tampilan ke situs netral dalam < 0,5 detik[cite: 1].

### 🛡️ 2. Tim Satgas PPKS (Petugas Lapangan / Admin Operasional)
* **Manajemen Laporan:** Memproses dan mengubah status laporan melalui tahapan: **Diterima ➔ Perlu Dilengkapi ➔ Terverifikasi ➔ Investigasi ➔ Tindak Lanjut ➔ Selesai**[cite: 1].
* **Penentuan Urgensi:** Pengaturan tingkat prioritas kasus (Rendah, Sedang, Tinggi)[cite: 1].
* **Case Notes:** Catatan internal investigasi rahasia[cite: 1].
* **Kelola Knowledge Base:** Membuat, mengubah, memublikasikan, dan mengarsipkan artikel edukasi yang menjadi sumber pengetahuan Chatbot AI[cite: 1].

### 👑 3. Ketua Satgas / Pimpinan Kampus (Super Admin / Eksekutif)
* **Dashboard Eksekutif:** Visualisasi statistik agregat, grafik tren kasus, dan distribusi status penanganan[cite: 1].
* **Audit Log System:** Memantau rekam jejak aktivitas operasional pengguna/petugas dalam mengakses data sensitif[cite: 1].
* **Manajemen Akun:** Mengelola kredensial dan hak akses petugas/konselor (*Least Privilege Principle*)[cite: 1].

---

## 🤖 Arsitektur & Alur AI Chatbot Guardrails

Chatbot AI diintegrasikan menggunakan **Google Gemini API** dengan batasan keamanan ketat (*Guardrails*)[cite: 1]:

```text
[Input Pertanyaan] ➔ [Cek Kondisi Darurat?]
                         │
        ┌────────────────┴────────────────┐
     (  Ya  )                           (Tidak)
        │                                 │
 [Tampilkan Pesan Darurat        [Cari Artikel Relevan di]
  + Kontak Satgas Langsung]      [   Knowledge Base      ]
                                          │
                                 [Penyamaran Data Pribadi]
                                 (Email, NIM, No HP -> ***)
                                          │
                                 [Kirim ke Gemini API]
                                          │
                         ┌────────────────┴────────────────┐
                      (Sukses)                          (Gagal)
                         │                                 │
                 [Respons AI + Sumber]            [Respons Cadangan/Fallback]
```[cite: 1]

* **Safety Guardrails:** Chatbot tidak pernah memberikan vonis hukum formal atau diagnosis psikologis[cite: 1]. Jika terdeteksi kata kunci darurat, AI langsung dihentikan dan menyajikan kontak darurat Satgas PPKS[cite: 1].

---

## 🛠️ Tech Stack

| Lapisan | Teknologi |
| :--- | :--- |
| **Framework Backend** | Laravel 13 (PHP 8.2+)[cite: 1] |
| **Autentikasi** | Laravel Breeze (v2.4.2+)[cite: 1] |
| **Frontend** | Blade Templates, Tailwind CSS, JavaScript[cite: 1] |
| **Database** | MySQL 8.0+[cite: 1] |
| **Storage & Security** | Laravel Filesystem (Private Storage), Enkripsi AES-256 (Bukti Laporan), Bcrypt Cost 10 (Password/PIN)[cite: 1] |
| **Layanan AI** | Google Gemini API Integration[cite: 1] |
| **Local Environment** | Laragon / Docker[cite: 1] |

---

## 🔒 Keamanan & Privasi (Security & Privacy)

* **Anonimitas Mutlak:** Log server & database tidak menyimpan Alamat IP, User-Agent, maupun lokasi perangkat pelapor anonim[cite: 1].
* **Role-Based Access Control (RBAC):** Restriksi akses berbasis peran sesuai prinsip *Least Privilege*[cite: 1].
* **Brute-force Protection:** Pembatasan percobaan PIN pelacakan (maksimal 5x percobaan berturut-turut sebelum dikunci sementara)[cite: 1].
* **Validasi Domain Email Kampus:** Registrasi akun mahasiswa hanya diizinkan menggunakan domain email resmi kampus terverifikasi[cite: 1].

---

## 🚀 Cara Instalasi Lokal

### Prasyarat
* PHP >= 8.2[cite: 1]
* Composer[cite: 1]
* Node.js & NPM[cite: 1]
* MySQL Database[cite: 1]

### Langkah-langkah

1. **Clone Repositori**
   ```bash
   git clone [https://github.com/Dipszi6/satgas-sakti.git](https://github.com/Dipszi6/satgas-sakti.git)
   cd satgas-sakti
   ```[cite: 1]

2. **Instal Dependensi PHP & Node.js**
   ```bash
   composer install
   npm install
   ```[cite: 1]

3. **Konfigurasi Environment (`.env`)**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```[cite: 1]

   Atur konfigurasi database dan API Key Gemini pada file `.env`:
   ```env
   DB_DATABASE=satgas_sakti
   DB_USERNAME=root
   DB_PASSWORD=

   GEMINI_API_KEY=your_gemini_api_key_here
   ```[cite: 1]

4. **Jalankan Migrasi & Seeder Database**
   ```bash
   php artisan migrate --seed
   ```[cite: 1]

5. **Jalankan Server Pengembangan**
   ```bash
   # Terminal 1
   npm run dev

   # Terminal 2
   php artisan serve
   ```[cite: 1]

   Akses aplikasi melalui browser di `http://localhost:8000`[cite: 1].

---

## 📄 Lisensi & Kredit

** Pradipa Amanta / [https://github.com/Dipszi6/satgas-sakti] **

Proyek ini dikembangkan sebagai **Proyek Berbasis Masalah (Problem-Based Project)** Mata Kuliah **Pemrograman Framework**, Program Studi S1 Informatika, Fakultas Teknik dan Ilmu Komputer, Universitas Pancasakti Tegal[cite: 1].

**Dosen Pengampu:** Gunawan Raharjo, S.Kom., M.Kom.[cite: 1]
