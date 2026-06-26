# Entity Relationship Diagram (ERD)

## Tabel Admin

| Field      | Tipe Data    | Keterangan       |
|-------     |-----------   |------------      |
| id         | BIGINT       | Primary Key      |
| name       | VARCHAR(255) | Nama Admin       |
| email      | VARCHAR(255) | Email Login      |
| password   | VARCHAR(255) | Password         |
| created_at | TIMESTAMP    | Otomatis Laravel |
| updated_at | TIMESTAMP    | Otomatis Laravel |


## Tabel Mahasiswa

| Field | Tipe Data | Keterangan |
|--------|-----------|------------|
| id | BIGINT | Primary Key |
| tahun_genbi | YEAR | Tahun penerima GenBI |
| nama | VARCHAR(255) | Nama mahasiswa |
| nim | VARCHAR(30) | Nomor Induk Mahasiswa |
| perguruan_tinggi | VARCHAR(255) | Nama perguruan tinggi |
| tempat_lahir | VARCHAR(100) | Tempat lahir |
| tanggal_lahir | DATE | Tanggal lahir |
| program_studi | VARCHAR(255) | Program studi |
| ipk | DECIMAL(3,2) | Indeks Prestasi Kumulatif |
| toefl | INT | Skor TOEFL |
| semester | INT | Semester aktif |
| jumlah_sks | INT | Jumlah SKS |
| pertama_kali_menerima | YEAR | Tahun pertama menerima GenBI |
| sudah_berapa_kali_menerima | INT | Total penerimaan |
| jenis_beasiswa | VARCHAR(100) | Jenis beasiswa |
| nominal_per_bulan | DECIMAL(12,2) | Nominal beasiswa per bulan |
| nominal_per_semester | DECIMAL(12,2) | Nominal beasiswa per semester |
| keterangan | TEXT | Catatan tambahan |
| created_at | TIMESTAMP | Otomatis Laravel |
| updated_at | TIMESTAMP | Otomatis Laravel |

---

## Relasi

Saat ini tidak terdapat relasi antar tabel.

Admin hanya menggunakan sistem untuk mengelola data mahasiswa.