# Sistem Informasi Digitalisasi Database Penerima Beasiswa GenBI
### Kantor Perwakilan Bank Indonesia Tegal

---

## Deskripsi

Sistem Informasi Digitalisasi Database Penerima Beasiswa GenBI merupakan aplikasi berbasis web yang digunakan untuk mengelola data penerima beasiswa GenBI Kantor Perwakilan Bank Indonesia Tegal.

Aplikasi ini dikembangkan menggunakan framework Laravel dengan tujuan menggantikan pengelolaan data berbasis Microsoft Excel sehingga proses pencarian, pengelolaan, import, export, dan pelaporan menjadi lebih mudah, cepat, dan efisien.

---

# Fitur

- Dashboard
- CRUD Data Mahasiswa
- Import Data Mahasiswa melalui Excel
- Export Data ke Excel
- Export Data ke PDF
- Activity Log
- Login Admin
- Responsive Design
- SweetAlert Notification

---

# Teknologi

- Laravel 12/13
- PHP 8.3+
- MySQL / MariaDB
- Bootstrap 5
- Bootstrap Icons
- Laravel Excel
- DomPDF

---

# Persyaratan

- PHP 8.3 atau lebih baru
- Composer
- Node.js
- npm
- MySQL / MariaDB
- Laragon / XAMPP

---

# Cara Instalasi

Clone repository

```bash
git clone <repository-url>
```

Masuk ke folder project

```bash
cd genbi
```

Install dependency PHP

```bash
composer install
```

Install dependency frontend

```bash
npm install
```

Copy file environment

```bash
cp .env.example .env
```

Generate application key

```bash
php artisan key:generate
```

Atur konfigurasi database pada file `.env`

```
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=
```

Import database MySQL menggunakan file:

```
genbi.sql
```

Jalankan migration apabila diperlukan

```bash
php artisan migrate
```

Compile asset

```bash
npm run build
```

atau

```bash
npm run dev
```

Jalankan aplikasi

```bash
php artisan serve
```

---

# Struktur Folder

```
app/
database/
public/
resources/
routes/
storage/
```

---

# Login

Login menggunakan akun administrator yang telah tersedia pada database.

---

# Fitur Import Excel

Format file Excel harus mengikuti template yang telah disediakan pada menu:

```
Import Excel
↓
Download Template
```

---

# Catatan

- Template Excel harus sesuai dengan format yang disediakan.
- Sistem hanya dapat diakses oleh administrator.
- Data mahasiswa dapat ditambahkan secara manual maupun melalui import Excel.

---

# Developer

Dikembangkan sebagai proyek digitalisasi database penerima Beasiswa GenBI Kantor Perwakilan Bank Indonesia Tegal.
