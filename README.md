<div align="center">

<img src="public/img/logo-celik-ilmu.svg" alt="Celik Ilmu FinTrack Logo" width="84" />

# Celik Ilmu FinTrack
**Web-Based Tuition Fee Invoicing & Operating Expense Management System**  
*Pusat Tuisyen Celik Ilmu MA & Mior*

![Laravel](https://img.shields.io/badge/Laravel-11%2F12%20MVC-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-3NF%20Schema-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-Vite-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![Chart.js](https://img.shields.io/badge/Chart.js-Analytics-FF6384?style=for-the-badge&logo=chartdotjs&logoColor=white)

</div>

---

## 1. Gambaran Keseluruhan Projek (*Project Overview*)

**Celik Ilmu FinTrack** ialah sistem pengurusan kewangan, pengebilan yuran bulanan murid, dan penjejakan perbelanjaan operasi berasaskan web yang dibangunkan khas untuk **Pusat Tuisyen Celik Ilmu MA & Mior**. Sistem ini menggabungkan fungsi *Transaction Processing System (TPS)* dan *Management Information System (MIS)* di atas seni bina **Laravel MVC** bersama pangkalan data hubungan **MySQL (3NF)**.

Sistem ini direka dengan kawalan akses berasaskan peranan (*Role-Based Access Control*) yang memisahkan portal operasi dalaman (**Admin / Pentadbir**) daripada portal pelanggan layan diri (**Parent / Ibu Bapa**) secara selamat, lengkap dengan pengesahan dokumen digital menggunakan **Kod QR**, laporan kewangan 12 bulan, dan sokongan dwibahasa (**Bahasa Melayu & Bahasa Inggeris**).

---

## 2. Ciri-Ciri Utama (*Key Features*)

* **Kawalan Akses 2-Peranan (`RoleMiddleware`):**
  * **Pentadbir (`Admin`):** Akses penuh ke papan pemuka analitik KPI, direktori murid, pakej program, penjanaan invois pukal, semakan & kelulusan bukti bayaran (*Approve / Reject*), rekod perbelanjaan operasi, laporan untung rugi 12 bulan, pengurusan pengguna, dan log jejak audit.
  * **Ibu Bapa / Penjaga (`Parent`):** Akses terhad dan selamat kepada profil keluarga, senarai bil yuran anak sendiri, muat naik resit/slip pembayaran (JPG/PNG/PDF), serta muat turun Invois & Resit Rasmi PDF berkod QR. Sebarang cubaan mengakses laluan perbelanjaan (`/expenses`) atau laporan dalaman (`/reports`) disekat secara automatik dengan status **`403 Unauthorized`**.
* **Penjanaan Invois Pukal Satu Klik (*One-Click Bulk Invoicing*):** Menjana bil bulanan secara automatik bagi semua murid aktif mengikut pakej program masing-masing dengan perlindungan daripada pertindihan bil pada bulan yang sama.
* **Aliran Pengesahan Bayaran & Kunci Resit Rasmi PDF:** Ibu bapa memuat naik bukti bayaran (`Unpaid` $\rightarrow$ `Pending`). Butang muat turun **Resit Rasmi PDF** dikunci secara automatik dan hanya dibuka sebaik sahaja pentadbir mengesahkan bayaran (`Approved` $\rightarrow$ `Paid`).
* **Dokumen A4 DomPDF Berkod QR:** Menjana cetakan rasmi bersaiz A4 lengkap benaman Kod QR pengesahan bagi **Invois Yuran**, **Resit Rasmi Bayaran**, **Kad Pengesahan Profil Pengguna**, dan **Penyata Kewangan Tahunan**.
* **Pengurusan Perbelanjaan Operasi & Kawalan Bajet:** Merekod bil utiliti, sewa premis, katering transit, dan elaun tutor bersama indikator peratusan penggunaan bajet bulanan mengikut kategori.
* **Analitik Masa Nyata & Laporan 12 Bulan (PDF & CSV Excel):** Visualisasi carta interaktif **Chart.js** melalui titik akhir JSON API (`/api/analytics/summary`), jam digital masa nyata (`Asia/Kuala_Lumpur`), *live-polling* lencana notifikasi, serta eksport penyata Untung Rugi (*Profit & Loss*) ke format **PDF** dan **CSV**.
* **Perlindungan Data (*Soft Deletes & Audit Trail*):** Arkib pemadaman lembut (*Soft Delete & Restore*) pada rekod murid, invois, dan perbelanjaan berserta rakaman jejak audit (`activity_logs`) bagi setiap transaksi kritikal.

---

## 3. Seni Bina Pangkalan Data (3NF) & Aliran Sistem

Pangkalan data sistem ini dinormalkan sepenuhnya sehingga **Bentuk Normal Ketiga (3NF)** merangkumi **8 jadual utama**: `users`, `programs`, `students`, `invoices`, `payments`, `expense_categories`, `expenses`, dan `activity_logs`.

### 3.1 Gambar Rajah Hubungan Entiti (*Entity Relationship Diagram*)
<div align="center">
  <img src="docs/erd-celik-ilmu-fintrack.svg" alt="ERD 3NF Celik Ilmu FinTrack" width="100%" />
</div>

### 3.2 Carta Alir Kerja Sistem (*2-Role Swimlane Workflow*)
<div align="center">
  <img src="docs/system-workflow.svg" alt="Aliran Kerja Sistem Celik Ilmu FinTrack" width="100%" />
</div>

---

## 4. Akaun Log Masuk Ujian (*Demo Credentials*)

Selepas menjalankan arahan migrasi dan *seeder* (`php artisan migrate:fresh --seed`), gunakan maklumat akaun berikut untuk menguji kedua-dua peranan pengguna:

| Peranan (*Role*) | Nama Pengguna | Alamat E-mel (*Username*) | Kata Laluan (*Password*) | Skop Akses Utama |
| :--- | :--- | :--- | :--- | :--- |
| **Pentadbir Utama (`admin`)** | Puan Mior Azlina | `admin@celikilmu.com` | `password123` | Akses penuh semua modul, kelulusan resit, belanja operasi & laporan 12 bulan. |
| **Staf Kewangan (`admin`)** | Encik Muhammad Arif | `staf@celikilmu.com` | `password123` | Pengurusan operasi harian, pendaftaran murid, pengebilan & pengesahan bayaran. |
| **Ibu Bapa / Penjaga (`parent`)** | Encik Ahmad Faizal | `parent@celikilmu.com` | `password123` | Semakan bil anak, muat naik bukti bayaran & muat turun resit PDF berkod QR. |
| **Ibu Bapa / Penjaga (`parent`)** | Puan Siti Sarah | `sarah@gmail.com` | `password123` | Semakan bil anak, muat naik bukti bayaran & muat turun resit PDF berkod QR. |
| **Ibu Bapa / Penjaga (`parent`)** | Encik Hafizuddin Omar | `hafiz@gmail.com` | `password123` | Semakan bil anak, muat naik bukti bayaran & muat turun resit PDF berkod QR. |

---

## 5. Panduan Pemasangan Tempatan (*Installation Guide — Laragon*)

Ikut langkah-langkah berikut untuk memasang dan menjalankan projek ini di persekitaran pembangunan tempatan (**Laragon**):

### Prasyarat Sistem
* **PHP** $\ge$ 8.2 (bersama sambungan `gd`, `mbstring`, `pdo_mysql`, `xml`)
* **Composer** $\ge$ 2.x
* **Node.js** $\ge$ 18.x & **NPM**
* **MySQL** $\ge$ 8.0 / MariaDB (melalui Laragon)

### Langkah Pemasangan

1. **Klon Repositori ke Direktori Laragon:**
   ```bash
   cd C:\laragon\www
   git clone https://github.com/<USERNAME-ANDA>/celik-ilmu-fintrack.git
   cd celik-ilmu-fintrack
   ```

2. **Pasang Pakej Kebergantungan PHP & Node.js:**
   ```bash
   composer install
   npm install
   ```

3. **Sediakan Fail Konfigurasi Persekitaran (`.env`):**
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
   Buka fail `.env` dan pastikan tetapan pangkalan data MySQL ditetapkan seperti berikut:
   ```env
   APP_NAME="Celik Ilmu FinTrack"
   APP_TIMEZONE=Asia/Kuala_Lumpur
   APP_URL=http://celik-ilmu-fintrack.test
   APP_LOCALE=ms
   APP_FALLBACK_LOCALE=en

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=celik_ilmu_fintrack
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Cipta Pangkalan Data Kosong & Jalankan Migrasi + Seeder 12 Bulan:**
   ```bash
   mysql -u root -e "CREATE DATABASE IF NOT EXISTS celik_ilmu_fintrack CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```

5. **Kompil Aset Antaramuka Tailwind CSS (Vite):**
   ```bash
   npm run build
   php artisan optimize:clear
   ```

6. **Akses Aplikasi Di Pelayar Web:**
   * **Melalui Virtual Host Laragon:** Muat semula Apache (*Laragon > Apache > Reload*) dan buka `http://celik-ilmu-fintrack.test`
   * **Melalui Pelayan Artisan:** Jalankan `php artisan serve` dan buka `http://127.0.0.1:8000`

---

## 6. Ujian Automatik (*Automated Feature Testing*)

Projek ini dilengkapi ujian integrasi automatik (`FinTrackWorkflowTest`) yang mengesahkan halaman log masuk, sekatan keselamatan `403` ke atas akaun Ibu Bapa, penjanaan invois pukal, penguncian Resit Rasmi PDF sebelum kelulusan Admin, fungsi *Soft Delete & Restore*, serta penjanaan Laporan Kewangan:

```bash
php artisan test --filter=FinTrackWorkflowTest
```

---

## 7. Struktur Direktori Utama

```text
celik-ilmu-fintrack/
├── app/
│   ├── Http/
│   │   ├── Controllers/       # 12 Pengawal MVC (Auth, Dashboard, Invoice, Payment, Expense, Report, PDF, API)
│   │   ├── Middleware/        # RoleMiddleware (RBAC) & LocaleMiddleware (BM/EN)
│   │   └── Requests/          # 13 Kelas FormRequest (Validasi Pelayan)
│   ├── Models/                # 8 Model Eloquent ORM (Lengkap Hubungan, Scopes & SoftDeletes)
│   └── Services/              # QrCodeService (Penjana Kod QR Base64 PNG/SVG)
├── database/
│   ├── migrations/            # Skema Pangkalan Data 3NF
│   └── seeders/               # Data Kewangan Realistik 12 Bulan (DatabaseSeeder)
├── docs/                      # Rajah Vektor ERD (SVG), Aliran Sistem (SVG) & Skrip DBML
├── lang/                      # Fail Terjemahan Dwibahasa (ms/ui.php & en/ui.php)
├── public/                    # Logo Rasmi, CSS Tema FinTrack & Enjin JS Livetime MYT
├── resources/views/           # Templat Blade Modular, Komponen UI & Cetakan A4 DomPDF
├── routes/web.php             # Definisi Laluan Web & Titik Akhir Analitik JSON
└── tests/Feature/             # Ujian Integrasi Aliran Kerja FinTrackWorkflowTest
```

---

## 8. Pembahagian Modul Ahli Kumpulan (*Team Contributors*)

| Bil. | Nama Ahli Kumpulan | No. Matrik | Branch Git | Tanggungjawab Modul Utama |
| :---: | :--- | :---: | :--- | :--- |
| 1 | **[NAMA PENUH AHLI 1]** | `[NO. MATRIK 1]` | `feat/core-auth-dashboard` | Pengesahan Pengguna, RBAC Middleware, Kad Profil QR, Dashboard KPI, API Chart.js & Log Audit |
| 2 | **[NAMA PENUH AHLI 2]** | `[NO. MATRIK 2]` | `feat/students-programs` | Pengurusan Pakej Program, Pendaftaran Direktori Murid, Muat Naik Dokumen & *Soft Deletes* |
| 3 | **[NAMA PENUH AHLI 3]** | `[NO. MATRIK 3]` | `feat/invoicing-payments` | Penjanaan Invois Pukal, Aliran Bukti & Kelulusan Bayaran, serta Cetakan Invois/Resit PDF Berkod QR |
| 4 | **[NAMA PENUH AHLI 4]** | `[NO. MATRIK 4]` | `feat/expenses-reporting` | Perbelanjaan Operasi, Kawalan Bajet Kategori, Laporan Untung Rugi 12 Bulan (PDF/CSV) & Dokumentasi |

---

<div align="center">
  <sub>Hak Cipta &copy; 2026 Pusat Tuisyen Celik Ilmu MA &amp; Mior &bull; Dibangunkan dengan Laravel MVC &amp; Tailwind CSS.</sub>
</div>