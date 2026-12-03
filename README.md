# E-Sangkep — Platform Musyawarah & Transparansi Banjar Digital

E-Sangkep adalah aplikasi web berbasis **Laravel** untuk mendukung partisipasi krama dan transparansi administrasi di lingkungan Banjar tradisional Bali. Terinspirasi dari nilai **Pawongan** dalam filosofi *Tri Hita Karana*, E-Sangkep memfasilitasi penyampaian aspirasi warga, pengelolaan agenda Sangkep, dokumentasi keputusan bersama, serta pemantauan tindak lanjut secara akuntabel.

> **Catatan Penting:** E-Sangkep adalah platform digital pendukung administrasi, komunikasi, dan dokumentasi—**bukan pengganti** mekanisme musyawarah adat atau proses pengambilan keputusan tradisional Sangkep Banjar.

---

## Teknologi yang Digunakan

- **Backend:** Laravel 12 (PHP ^8.2), Arsitektur Monolitik MVC
- **Frontend:** Laravel Blade + Komponen Blade Reusable
- **Styling:** Tailwind CSS v4 (`@tailwindcss/vite`)
- **Interaktivitas:** Alpine.js
- **Database:** MySQL (Eloquent ORM)
- **Asset Bundler:** Vite
- **Zona Waktu:** WITA (`Asia/Makassar`)

---

## Persyaratan Sistem

- PHP >= 8.2 (ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`)
- Composer >= 2.x
- Node.js >= 20.x & npm
- MySQL / MariaDB (misalnya melalui XAMPP)

---

## Panduan Instalasi & Menjalankan Lokal

1. **Masuk ke direktori proyek dan pasang dependensi PHP:**
   ```bash
   composer install
   ```

2. **Pasang dependensi frontend dan build aset Vite:**
   ```bash
   npm install
   npm run build
   ```

3. **Konfigurasi Environment (`.env`):**
   Salin `.env.example` menjadi `.env` jika belum ada, lalu sesuaikan koneksi MySQL:
   ```env
   APP_NAME="E-Sangkep"
   APP_LOCALE=id
   APP_FALLBACK_LOCALE=id

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=esangkep
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```

5. **Buat Database MySQL:**
   Pastikan layanan MySQL berjalan, lalu buat database bernama `esangkep`.

6. **Jalankan Migrasi dan Seeder Data Demo:**
   ```bash
   php artisan migrate --seed
   ```

7. **Jalankan Server Pengembangan Lokal:**
   ```bash
   php artisan serve
   ```
   Buka browser dan akses: `http://127.0.0.1:8000`

---

## Akun Demo (Khusus Pengembangan Lokal)

| Peran | Email | Kata Sandi |
|---|---|---|
| **Pengurus Banjar (Admin)** | `admin@esangkep.test` | `password` |
| **Krama Banjar (Warga)** | `krama@esangkep.test` | `password` |

> **Peringatan Keamanan:** Kredensial di atas hanya untuk keperluan pengembangan lokal. Wajib mengganti seluruh kata sandi dan menonaktifkan data demo sebelum deployment ke lingkungan produksi.

---

## Modul Utama Aplikasi

1. **Autentikasi & Otorisasi Berbasis Peran**
   - Halaman masuk split-screen dengan identitas visual modern & motif geometris Bali.
   - Pengalihan otomatis sesuai peran (`Pengurus Banjar` &rarr; `/admin/dashboard`, `Krama Banjar` &rarr; `/krama/dashboard`).
   - Proteksi rute menggunakan middleware `role`, Policy resource, serta unduhan lampiran terotorisasi.
2. **Dashboard Pengurus & Portal Krama**
   - Statistik dinamis dari database (jumlah krama, aspirasi, jadwal sangkep, keputusan, dan tindak lanjut).
3. **Aspirasi Krama**
   - Krama dapat mengajukan, mengubah/menghapus (saat masih berstatus *Diajukan*), dan memantau status aspirasi.
   - Pengurus dapat meninjau dengan transisi status terkontrol, memberi tanggapan, dan menghubungkan aspirasi ke Agenda Sangkep.
4. **Manajemen Agenda Sangkep & Notulensi**
   - Pengelolaan jadwal sangkep, penyusunan & pengurutan agenda, pencatatan notulensi, kesimpulan, serta dokumentasi.
5. **Keputusan Bersama & Pemantauan Tindak Lanjut**
   - Pencatatan keputusan hasil sangkep beserta item tindak lanjut dan penanggung jawab.
   - Pembaruan progres tersimpan secara historis (*append-only timeline*), perhitungan rata-rata progres otomatis per keputusan, dan penandaan otomatis item melewati batas waktu (*overdue*).
6. **Laporan & Ekspor CSV**
   - Rekapitulasi aspirasi, sangkep, keputusan, dan tindak lanjut dengan filter tanggal serta ekspor CSV.

---

## Struktur Proyek Utama

- `app/Models/` — Model Eloquent (`User`, `Aspiration`, `AspirationCategory`, `Meeting`, `MeetingAgenda`, `Decision`, `ActionItem`, `ProgressUpdate`, `AppNotification`, `ActivityLog`)
- `app/Http/Controllers/Admin/` — Kontroler modul Pengurus Banjar
- `app/Http/Controllers/Krama/` — Kontroler Portal Transparansi Krama
- `app/Policies/` — Kebijakan otorisasi akses dan pembaruan progres
- `database/migrations/` & `database/seeders/` — Skema tabel MySQL & data awal
- `resources/views/` — Tampilan Blade (layout, komponen UI, halaman Admin & Krama)
- `tests/Feature/` — Pengujian fitur autentikasi, otorisasi, aspirasi, dan progres tindak lanjut
