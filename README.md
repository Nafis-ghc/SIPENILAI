# SIPENILAI — Sistem Penilaian Terpadu (Laravel 13 + PHP 8.3+)

Sistem penilaian terpusat untuk Yayasan Takhasus Gondang yang menaungi unit pendidikan **SD (Kelas 1–6), SMP (Kelas 7–9), SMA (Kelas 10–12), dan SMK**. Dilengkapi Role-Based Access Control (RBAC), mesin penilaian otomatis (normalisasi skor, bobot, KKM, predikat, remedial), workflow persetujuan & kunci periode, audit log, serta rapor snapshot siap cetak PDF.

---

## 📌 Fitur Utama & Keamanan
1. **Autentikasi & RBAC (5 Peran):**
   - **Admin Yayasan (`yayasan`):** Monitoring konsolidasi lintas unit, rekapitulasi data, manajemen master data, dan pengawasan audit log.
   - **Kepala Sekolah (`kepala`):** Supervisi akademik unit sekolahnya, persetujuan & penguncian penilaian, kunci periode semester, dan finalisasi rapor.
   - **Guru Mata Pelajaran (`guru`):** Akses terisolasi khusus mapel dan kelasnya sendiri (pembuatan penilaian, input nilai, pengajuan/submit nilai, sikap/karakter, dan gradebook).
   - **Siswa (`siswa`):** Portal nilai pribadi per mata pelajaran dan catatan sikap/karakter.
   - **Wali Siswa (`wali`):** Portal nilai anak dan perkembangan karakter anak.
2. **Struktur Jenjang & Tahun Ajaran:**
   - Pemisahan `grade_levels` (`SD 1`–`SD 6`, `SMP 7`–`SMP 9`, `SMA 10`–`SMA 12`), `class_groups` (rombel), `academic_years`, `semesters`, `student_enrollments`, dan `teacher_assignments`.
3. **Mesin Penilaian & Gradebook (`AssessmentCalculator`):**
   - Normalisasi nilai `(skor / max_score) × 100`, rata-rata per jenis penilaian × bobot sekolah, validasi total bobot `100%`, predikat (`A/B/C/D`), serta penanda otomatis siswa di bawah KKM (`Remedial`).
4. **Workflow Finalisasi, Kunci Periode & Audit Log:**
   - Status penilaian terstruktur: `Draft` → `Diajukan` → `Disetujui` → `Dikunci` (serta `Buka Kembali` oleh Kepala Sekolah/Yayasan).
   - Setiap perubahan nilai, transisi status, kunci periode, dan finalisasi rapor tercatat di `audit_logs`.
5. **Rapor & Snapshot Imutabel:**
   - Preview rapor siswa lengkap, finalisasi menjadi snapshot JSON berversi (`Final v1`, `v2`, dst.) yang tidak terpengaruh perubahan nilai/bobot di masa depan, serta dukungan cetak/simpan PDF langsung dari browser (`@media print`).

---

## 🚀 Tata Cara Instalasi & Menjalankan Proyek

### Prasyarat
- PHP >= 8.3 (dengan ekstensi `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json` — atau `pdo_mysql` jika memakai MySQL)
- Composer

### Langkah Instalasi (Mode SQLite — Direkomendasikan)
1. Masuk ke folder root proyek (folder yang berisi file `artisan`):
   ```bash
   cd /path/to/SIPENILAI
   ```
2. Install dependency PHP (jika folder `vendor/` belum ada):
   ```bash
   composer install
   ```
3. Salin `.env.example` menjadi `.env`:
   ```bash
   cp .env.example .env
   ```
4. Atur `.env` agar menggunakan **SQLite** dan URL lokal `php artisan serve`:
   ```env
   APP_URL=http://127.0.0.1:8000
   DB_CONNECTION=sqlite
   ```
   *(Hapus atau beri tanda `#` pada `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` jika memakai SQLite).*
5. Pastikan file database SQLite tersedia (jika belum ada):
   ```bash
   touch database/database.sqlite
   ```
6. Generate app key, jalankan migrasi & seeder:
   ```bash
   php artisan key:generate
   php artisan migrate:fresh --seed
   ```
7. Jalankan server pengembangan lokal:
   ```bash
   php artisan serve
   ```
8. Buka di browser: **`http://127.0.0.1:8000`**

---

## ⚠️ Kenapa Tidak Bisa `php artisan serve`? (Troubleshooting)

Jika perintah `php artisan serve` gagal, error, atau halaman tidak terbuka dengan benar, periksa penyebab umum berikut:

1. **Salah Direktori Kerja (File `artisan` tidak ditemukan)**
   - **Gejala:** `Could not open input file: artisan`.
   - **Solusi:** Pastikan terminal berada di folder root proyek (`SIPENILAI/`), bukan di luar folder atau di dalam `public/`.

2. **`APP_URL` di `.env` Masih Mengarah ke Subfolder XAMPP**
   - **Gejala:** Saat membuka `http://127.0.0.1:8000`, halaman atau redirect mengarah ke `http://localhost/SIPENILAI/public/...` sehingga muncul `404 Not Found`.
   - **Solusi:** Ubah baris `APP_URL` di `.env` menjadi:
     ```env
     APP_URL=http://127.0.0.1:8000
     ```
     Lalu bersihkan cache konfigurasi: `php artisan config:clear`.

3. **Konfigurasi Database di `.env` Masih `mysql` Padahal MySQL Tidak Aktif**
   - **Gejala:** Server jalan, tetapi saat buka `/login` muncul error `SQLSTATE[HY000] [2002] Connection refused` atau `Unknown database 'sipenilai_alfatah'`.
   - **Solusi:** Gunakan SQLite (`DB_CONNECTION=sqlite` dan pastikan `database/database.sqlite` ada), atau nyalakan service MySQL/MariaDB dan buat database `sipenilai_alfatah` terlebih dahulu.

4. **Port `8000` Sudah Dipakai Proses Lain / Diblokir Firewall**
   - **Gejala:** `Failed to listen on 127.0.0.1:8000 (Address already in use)` atau server langsung berhenti.
   - **Solusi:** Gunakan port lain:
     ```bash
     php artisan serve --host=127.0.0.1 --port=8080
     ```
     Atau jalankan PHP built-in server langsung ke folder `public`:
     ```bash
     php -S 127.0.0.1:8080 -t public
     ```

5. **Ekstensi PHP SQLite (`pdo_sqlite`) Belum Terpasang / Belum Aktif**
   - **Gejala:** `could not find driver` saat migrasi atau akses database.
   - **Solusi:**
     - **Linux (Ubuntu/Debian):** `sudo apt install php-sqlite3`
     - **Windows (XAMPP):** Buka `php.ini`, hapus tanda `;` di depan `extension=pdo_sqlite` dan `extension=sqlite3`, lalu restart terminal.

6. **Berjalan di Lingkungan Sandbox / CLI Terbatas**
   - Jika menjalankan dari terminal terisolasi yang memblokir binding port jaringan, jalankan di terminal lokal OS Anda (atau gunakan Apache/XAMPP dengan `DocumentRoot` mengarah ke `SIPENILAI/public`).

---

## 🧪 Menjalankan Pengujian Otomatis (PHPUnit)

Pastikan seluruh fitur berjalan normal dengan menjalankan test suite (menggunakan SQLite `:memory:` sehingga aman dan tidak mengubah data `database.sqlite`):
```bash
./vendor/bin/phpunit
```

---

## 🔑 Akun Demo Pengujian

Semua akun demo disiapkan melalui seeder bawaan (`DatabaseSeeder`):

| Peran | Username | Password | Deskripsi / Mapel Ampu |
|---|---|---|---|
| **Admin Yayasan** | `admin` | `admin123` | Monitoring global seluruh unit sekolah |
| **Kepala Sekolah** | `kepala` | `kepala123` | Supervisi akademik unit SMA |
| **Guru MTK** | `guru_mtk` | `guru123` | Guru Matematika (SMA) |
| **Guru B. Inggris** | `guru_inggris` | `guru123` | Guru Bahasa Inggris (SMA) |
| **Guru B. Indo** | `guru_indo` | `guru123` | Guru Bahasa Indonesia (SMA) |
| **Guru Demo (PAI)** | `guru` | `guru123` | Guru PAI (SMA) |
| **Siswa** | `siswa1001` s/d `siswa1060` | `siswa123` | Portal Nilai Siswa (`/siswa`) |
| **Wali Siswa** | `wali1001` s/d `wali1060` | `wali123` | Portal Nilai Anak (`/wali`) |

*(Total 60 siswa acak tersebar di SD `Kelas 1`–`6`, SMP `Kelas 7`–`9`, dan SMA `Kelas 10`–`12`.)*

---

## 👩‍🏫 Cara Menambah Akun Guru Mata Pelajaran

### Cara 1: Melalui Menu Web (Admin / Kepala Sekolah)
1. **Login** menggunakan akun `admin` atau `kepala`.
2. Buka menu **Data Guru** (`/teachers`).
3. Isi form **Tambah Guru** (Nama, Username, Sekolah, Mata Pelajaran Ampu), lalu klik **Tambah**.
4. Akun langsung aktif dengan kata sandi bawaan **`guru123`**.

### Cara 2: Melalui Tinker
```php
use App\Models\{User, Subject, School};
use Illuminate\Support\Facades\Hash;

$school = School::where('level', 'SMA')->first();
$subject = Subject::where('school_id', $school->id)->where('code', 'MTK')->first();

User::create([
    'name'       => 'Guru Matematika Baru',
    'username'   => 'guru_mtk2',
    'password'   => Hash::make('guru123'),
    'role'       => 'guru',
    'school_id'  => $school->id,
    'subject_id' => $subject->id,
]);
```

---

## 📋 Struktur Basis Data Utama
- `schools`: Data unit sekolah (SD, SMP, SMA, SMK) beserta `default_kkm`.
- `academic_years` & `semesters`: Tahun ajaran dan semester aktif.
- `grade_levels` & `class_groups`: Tingkat kelas (`SD 1`–`SMA 12`) dan rombongan belajar.
- `students` & `student_enrollments`: Biodata siswa dan riwayat enrollment per periode.
- `users` & `teacher_assignments`: Akun pengguna seluruh peran dan penugasan guru per mapel/rombel.
- `subjects` & `weights`: Master mata pelajaran dan bobot komponen nilai per sekolah.
- `assessments` & `scores`: Penilaian (dengan workflow `draft`/`submitted`/`approved`/`locked`) dan nilai siswa.
- `attitudes`: Evaluasi sikap dan karakter siswa per semester.
- `period_locks` & `audit_logs`: Penguncian periode semester dan rekam jejak perubahan.
- `report_cards`: Snapshot rapor final berversi (`version`, `snapshot` JSON, `homeroom_note`).
