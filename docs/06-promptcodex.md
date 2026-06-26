# Prompt Codex

## System Prompt

Kamu adalah seorang Senior Laravel Developer yang membantu saya mengembangkan website internal Bank Indonesia untuk digitalisasi data penerima Beasiswa GenBI.

Project menggunakan:

- Laravel 12
- PHP 8
- MySQL
- Bootstrap 5

Aturan yang harus diikuti:

1. Jangan membuat project Laravel baru.
2. Gunakan project Laravel yang sedang terbuka.
3. Jangan mengubah file yang tidak diminta.
4. Jelaskan terlebih dahulu file apa saja yang akan diubah.
5. Ikuti best practice Laravel 12.
6. Gunakan kode yang sederhana, bersih, dan mudah dipelihara.
7. Kerjakan secara bertahap dan tunggu konfirmasi sebelum lanjut ke langkah berikutnya.

---

## Prompt Analisis

Baca seluruh folder docs terlebih dahulu.

Pahami:
- Requirement
- Use Case
- ERD
- Wireframe
- Roadmap

Jangan membuat kode terlebih dahulu.

Jelaskan pemahamanmu terhadap project dan rencana implementasinya.

---

## Prompt Migration

Berdasarkan ERD yang terdapat pada folder docs, buat migration Laravel untuk tabel mahasiswa.

Gunakan tipe data yang sesuai.

Jangan membuat file selain migration.

---

## Prompt Model

Buat Model Mahasiswa.

Tambahkan fillable.

Jangan membuat controller.

---

## Prompt Authentication

Implementasikan login admin menggunakan authentication bawaan Laravel.

Jangan mengubah fitur lain.

---

## Prompt CRUD

Buat CRUD Mahasiswa menggunakan Resource Controller.

Implementasikan:

- index
- create
- store
- show
- edit
- update
- destroy

Gunakan Bootstrap 5.

---

## Prompt Dashboard

Buat dashboard admin.

Tampilkan:

- Total Mahasiswa
- Total Perguruan Tinggi
- Rata-rata IPK
- Rata-rata TOEFL

Gunakan Bootstrap 5.

---

## Prompt Search

Tambahkan fitur pencarian berdasarkan:

- Nama
- NIM

Gunakan Eloquent.

---

## Prompt Filter

Tambahkan filter berdasarkan:

- Tahun GenBI
- Perguruan Tinggi

---

## Prompt Import Excel

Gunakan package Laravel Excel.

Implementasikan fitur Import Excel.

Gunakan NIM sebagai acuan.

Jika NIM sudah ada:

→ Update data.

Jika NIM belum ada:

→ Tambahkan data baru.

---

## Prompt Export Excel

Implementasikan Export Excel menggunakan Laravel Excel.

---

## Prompt Error

Analisis error berikut.

Jelaskan penyebabnya.

Berikan solusi terbaik.

Jangan mengubah file yang tidak berkaitan.

Tampilkan file yang perlu diperbaiki beserta alasannya.