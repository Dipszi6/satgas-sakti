# 🛡️ Satgas Sakti — Portal Pelaporan & Pendampingan PPKS

**Satgas Sakti** merupakan rancangan aplikasi web untuk mendukung pelaporan, pemantauan, dan pendampingan terkait pencegahan dan penanganan kekerasan seksual di lingkungan perguruan tinggi. Aplikasi ini dikembangkan menggunakan **Laravel 13** dan dirancang untuk mengintegrasikan layanan informasi berbasis kecerdasan buatan (Artificial Intelligence/AI) melalui **Google Gemini API**.

Satgas Sakti bertujuan menyediakan mekanisme pelaporan yang terstruktur, mendukung pilihan pelaporan anonim, memfasilitasi pemantauan perkembangan laporan menggunakan Ticket ID dan PIN, serta menyediakan chatbot informasi yang memanfaatkan Knowledge Base terverifikasi.

> **Status proyek:** Tahap perencanaan dan pengembangan. Ketersediaan fitur, integrasi layanan, dan penerapan mekanisme keamanan perlu disesuaikan dengan implementasi aktual aplikasi.

---

## 📌 Latar Belakang dan Regulasi

Kekerasan seksual di lingkungan perguruan tinggi merupakan persoalan yang membutuhkan mekanisme pencegahan, pelaporan, penanganan, dan pendampingan yang terstruktur. Hambatan seperti stigma, ketimpangan relasi kuasa, dan kekhawatiran terhadap kerahasiaan dapat memengaruhi keberanian korban atau pelapor untuk mencari bantuan.

Satgas Sakti dirancang sebagai portal pendukung yang memudahkan penyampaian laporan, pemantauan proses penanganan, serta akses terhadap informasi dan layanan pendampingan.

Pengembangan sistem mengacu pada regulasi yang relevan, antara lain:

- **Permendikbudristek Nomor 55 Tahun 2024** tentang Pencegahan dan Penanganan Kekerasan di Lingkungan Perguruan Tinggi.
- **Undang-Undang Nomor 27 Tahun 2022** tentang Pelindungan Data Pribadi.

Penerapan ketentuan tersebut perlu disesuaikan dengan kebutuhan institusi, kebijakan yang berlaku, serta hasil evaluasi keamanan sistem.

---

## ✨ Fitur Utama

### 1. Pelapor dan Pengguna Publik

- **Pelaporan Anonim:** Rancangan formulir pelaporan yang memungkinkan pengguna menyampaikan laporan tanpa membuat akun.
- **Pelacakan Laporan:** Pemantauan perkembangan laporan menggunakan Ticket ID dan PIN.
- **Komunikasi Dua Arah:** Fasilitas komunikasi antara pelapor dan petugas untuk mendukung proses penanganan.
- **Permohonan Pendampingan:** Pengajuan kebutuhan pendampingan psikologis, hukum, atau administratif.
- **Lampiran Bukti:** Dukungan unggah dokumen atau gambar sebagai bukti pendukung sesuai ketentuan sistem.
- **Chatbot Informasi AI:** Asisten informasi mengenai prosedur pelaporan, pencegahan, penanganan, dan layanan pendampingan.
- **Quick Exit:** Rancangan fitur untuk mengalihkan tampilan halaman secara cepat demi membantu pengguna menjaga privasi saat menggunakan portal.

### 2. Petugas Satgas PPKS

- **Manajemen Laporan:** Melihat, memverifikasi, dan memperbarui status laporan sesuai kewenangan.
- **Alur Penanganan:** Pengelolaan laporan melalui tahapan:
  
  `Diterima → Perlu Dilengkapi → Terverifikasi → Investigasi → Tindak Lanjut → Selesai`

- **Pengelolaan Prioritas:** Pengelompokan laporan berdasarkan tingkat urgensi.
- **Catatan Internal:** Penyimpanan catatan penanganan yang hanya dapat diakses oleh pihak berwenang.
- **Pengelolaan Knowledge Base:** Pembuatan, penyuntingan, publikasi, dan pengarsipan artikel informasi yang menjadi sumber chatbot.

### 3. Ketua Satgas

- **Dashboard Monitoring:** Penyajian ringkasan statistik dan perkembangan penanganan laporan.
- **Pemantauan Aktivitas:** Akses terhadap rekam jejak aktivitas yang relevan untuk pengawasan dan akuntabilitas.
- **Pengelolaan Akses:** Pengaturan akun dan kewenangan petugas sesuai prinsip *Least Privilege*.
- **Evaluasi Penanganan:** Pemantauan distribusi status laporan untuk membantu evaluasi operasional.

**Ketentuan akses:** Petugas dan Ketua Satgas harus masuk melalui halaman login sebelum mengakses dashboard masing-masing. Pembuatan akun internal dilakukan oleh administrator atau pihak berwenang, bukan melalui registrasi publik.

---

## 🤖 Arsitektur dan Alur AI Chatbot

Chatbot Satgas Sakti dirancang menggunakan Google Gemini API dengan pendekatan *Knowledge Base Grounding* dan mekanisme pengamanan (*guardrails*) untuk membantu memberikan informasi yang relevan.

```mermaid
flowchart TD
    A["Pengguna mengirim pertanyaan"] --> B{"Indikasi kondisi darurat?"}

    B -- Ya --> C["Tampilkan informasi keselamatan dan kontak Satgas"]
    B -- Tidak --> D["Cari artikel relevan di Knowledge Base"]

    D --> E["Samarkan data pribadi yang terdeteksi"]
    E --> F["Kirim pertanyaan dan konteks ke Gemini API"]

    F --> G{"Respons API berhasil?"}

    G -- Ya --> H["Tampilkan jawaban dan sumber informasi"]
    G -- Tidak --> I["Tampilkan respons cadangan"]

    C --> J["Selesai"]
    H --> J
    I --> J
```

### Prinsip Pengamanan Chatbot

- **Penanganan Kondisi Darurat:** Jika indikator kondisi darurat terdeteksi, sistem dirancang untuk memprioritaskan informasi keselamatan dan kontak Satgas tanpa memanggil Gemini API.
- **Knowledge Base Terverifikasi:** Konteks jawaban bersumber dari artikel informasi yang telah ditinjau dan dipublikasikan.
- **Penyamaran Data Pribadi:** Pola data yang dapat dikenali, seperti alamat email, nomor telepon, dan NIM, dirancang untuk disamarkan sebelum pertanyaan dikirim ke layanan AI.
- **Respons Cadangan:** Sistem menyediakan informasi alternatif apabila layanan AI gagal atau tidak tersedia.
- **Batasan Jawaban:** Chatbot berfungsi sebagai sumber informasi awal, bukan pengganti pendampingan profesional, penilaian psikologis, atau keputusan hukum formal.

Penyamaran berbasis pola tidak menjamin semua informasi pribadi terdeteksi. Oleh karena itu, pengguna perlu diingatkan untuk tidak memasukkan informasi identitas sensitif ke dalam percakapan chatbot.

---

## 🛠️ Tech Stack

| Lapisan | Teknologi | Kegunaan |
|---|---|---|
| Backend | Laravel 13 | Logika aplikasi, routing, controller, dan pengelolaan proses bisnis |
| Bahasa Backend | PHP 8.3+ | Implementasi logika aplikasi |
| Frontend | Blade Templates | Penyajian halaman aplikasi |
| Styling | Tailwind CSS | Pengaturan tampilan antarmuka |
| Interaktivitas | JavaScript | Interaksi dinamis pada halaman |
| Database | MySQL | Penyimpanan data pengguna, laporan, dan informasi pendukung |
| Autentikasi | Laravel Breeze, jika digunakan pada implementasi | Fondasi autentikasi pengguna |
| Penyimpanan Berkas | Laravel Filesystem | Pengelolaan berkas unggahan |
| Layanan AI | Google Gemini API | Pemrosesan pertanyaan chatbot |
| Lingkungan Lokal | Laragon | Menjalankan lingkungan pengembangan lokal |
| Version Control | Git dan GitHub | Pengelolaan versi kode sumber |

Versi paket, konfigurasi keamanan, dan status integrasi mengikuti implementasi aktual dalam repositori.

---

## 🔒 Keamanan dan Privasi

Satgas Sakti dirancang dengan memperhatikan kerahasiaan informasi pelapor dan pembatasan akses terhadap data sensitif.

Prinsip keamanan yang menjadi bagian dari rancangan meliputi:

- **Role-Based Access Control (RBAC):** Pembatasan akses berdasarkan peran dan kewenangan pengguna.
- **Least Privilege:** Setiap akun hanya memperoleh hak akses yang diperlukan untuk menjalankan tugasnya.
- **Perlindungan Data Pelaporan:** Pembatasan akses terhadap identitas pelapor, isi laporan, catatan internal, dan lampiran.
- **Perlindungan Akses Pelacakan:** Pembatasan percobaan PIN dan mekanisme penguncian sementara untuk mengurangi risiko percobaan akses berulang.
- **Validasi Input:** Pemeriksaan data yang diterima dari formulir dan berkas yang diunggah.
- **Audit Log:** Pencatatan aktivitas penting untuk mendukung pengawasan dan akuntabilitas.
- **Perlindungan Kredensial:** Penyimpanan kata sandi menggunakan mekanisme hashing yang sesuai dengan framework.
- **Pengelolaan Rahasia Aplikasi:** Penyimpanan kunci API dan konfigurasi sensitif melalui environment variables, bukan di repositori publik.

Perlu diperhatikan bahwa pelaporan anonim tidak otomatis menjamin anonimitas mutlak. Log server, layanan infrastruktur, dan mekanisme operasional lainnya perlu dievaluasi agar tidak mengungkap identitas pelapor secara tidak semestinya.

Seluruh mekanisme keamanan tersebut perlu diterapkan dan diuji sebelum aplikasi digunakan untuk menangani laporan nyata.

---

## 🚀 Instalasi dan Konfigurasi Lokal

### Prasyarat

Pastikan perangkat pengembangan telah memiliki:

- PHP 8.3 atau versi yang memenuhi persyaratan Laravel 13.
- Composer.
- Node.js dan NPM.
- MySQL.
- Git.
- Laragon atau lingkungan pengembangan lain yang kompatibel.

### 1. Clone Repositori

```bash
git clone https://github.com/Dipszi6/satgas-sakti.git
cd satgas-sakti
```

### 2. Instal Dependensi

```bash
composer install
npm install
```

### 3. Konfigurasi Environment

Salin berkas konfigurasi contoh menjadi `.env`.

Pada Windows Command Prompt:

```bat
copy .env.example .env
```

Kemudian buat application key:

```bash
php artisan key:generate
```

### 4. Konfigurasi Database

Buat database MySQL bernama `satgas_sakti`, kemudian sesuaikan konfigurasi dalam `.env`.

```env
APP_NAME="Satgas Sakti"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=satgas_sakti
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan nama pengguna dan kata sandi dengan konfigurasi MySQL pada perangkat masing-masing.

### 5. Konfigurasi Gemini API

Jika integrasi Gemini sudah tersedia dalam kode aplikasi, tambahkan kunci API melalui `.env` menggunakan nama variabel yang dibaca oleh implementasi.

Contoh jika aplikasi menggunakan `GEMINI_API_KEY`:

```env
GEMINI_API_KEY=isi_dengan_api_key_anda
```

Pastikan nama variabel tersebut sesuai dengan kode integrasi. Jangan mengunggah API key ke GitHub.

### 6. Migrasi Database

Jalankan migrasi:

```bash
php artisan migrate
```

Jika repositori telah menyediakan seeder yang diperlukan, jalankan:

```bash
php artisan db:seed
```

Alternatifnya, `php artisan migrate --seed` dapat digunakan apabila seeder sudah tersedia dan siap dijalankan.

### 7. Jalankan Aplikasi

Buka dua terminal pada direktori proyek.

**Terminal 1 — Frontend assets**

```bash
npm run dev
```

**Terminal 2 — Laravel development server**

```bash
php artisan serve
```

Buka aplikasi melalui:

http://localhost:8000

> **Catatan:** Langkah instalasi di atas merupakan panduan dasar. Pastikan dependensi, migrasi, seeder, variabel environment, dan integrasi API sudah tersedia dalam repositori sebelum menjalankan aplikasi secara menyeluruh.

---

## 📂 Gambaran Struktur Aplikasi

Berikut gambaran umum struktur proyek Laravel yang dituju:

```text
satgas-sakti/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   └── Models/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
│   └── web.php
├── storage/
├── tests/
├── .env.example
├── composer.json
├── package.json
└── README.md
```

Struktur tersebut merupakan gambaran umum dan dapat berkembang mengikuti kebutuhan implementasi Satgas Sakti.

---

## 👨‍💻 Pengembang dan Kredit

**Pengembang:** Pradipa Amanta

**Repositori:** [Dipszi6/satgas-sakti](https://github.com/Dipszi6/satgas-sakti)

**Mata Kuliah:** Pemrograman Framework  
**Program Studi:** S1 Informatika  
**Fakultas:** Teknik dan Ilmu Komputer  
**Universitas:** Universitas Pancasakti Tegal

**Dosen Pengampu:** Gunawan Raharjo, S.Kom., M.Kom.

Proyek ini dikembangkan sebagai bagian dari kegiatan akademik berbasis pemecahan masalah (*Problem-Based Project*).

---

## 📄 Lisensi

Lisensi proyek belum ditentukan. Penggunaan, modifikasi, dan distribusi kode sumber mengikuti ketentuan yang ditetapkan oleh pemilik repositori hingga berkas lisensi resmi ditambahkan.
