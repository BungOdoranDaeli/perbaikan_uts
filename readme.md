# Tugasku

## Identitas Mahasiswa

**Nama:** Bung Odoran Daeli

**NIM:** 202359201031

**Mata Kuliah:** Pemrograman Web II

**Tahun:** 2026

---

## Deskripsi Aplikasi

Tugasku adalah aplikasi manajemen tugas berbasis web yang dibangun menggunakan framework Laravel. Aplikasi ini digunakan untuk membantu pengguna mencatat tugas yang harus dikerjakan, mengelola status penyelesaian tugas, serta melihat laporan tugas berdasarkan tanggal deadline.

Pengembangan aplikasi dilakukan menggunakan metode **Test Driven Development (TDD)** dengan memanfaatkan PHPUnit sebagai framework pengujian.

---

## Fitur Aplikasi

### 1. Manajemen Tugas

* Menambahkan tugas baru.
* Menampilkan seluruh daftar tugas.
* Mengedit tugas yang belum selesai.
* Menghapus tugas yang belum selesai.

### 2. Penyelesaian Tugas

* Menandai tugas sebagai selesai.
* Menyimpan waktu penyelesaian tugas.

### 3. Daftar Tugas Selesai

* Menampilkan seluruh tugas yang telah selesai.
* Menampilkan tanggal dan waktu penyelesaian tugas.
* Filter tugas selesai berdasarkan rentang tanggal.

### 4. Laporan Tugas

* Menampilkan jumlah tugas berdasarkan tanggal deadline.
* Menampilkan jumlah tugas selesai dan belum selesai pada setiap tanggal.

### 5. Pengujian (TDD)

Aplikasi telah dilengkapi dengan pengujian otomatis menggunakan PHPUnit untuk memastikan fitur berjalan dengan baik.

Pengujian yang tersedia:

* Membuat tugas.
* Melihat daftar tugas.
* Menyelesaikan tugas.
* Mengubah tugas.
* Menghapus tugas.
* Melihat tugas selesai.
* Melihat laporan tugas.

---

## Teknologi yang Digunakan

* PHP 8.x
* Laravel 12
* SQLite
* PHPUnit
* HTML
* CSS

---

## Struktur Fitur

| Fitur                    | Status |
| ------------------------ | ------ |
| Tambah Tugas             | ✅      |
| Lihat Tugas              | ✅      |
| Edit Tugas               | ✅      |
| Hapus Tugas              | ✅      |
| Selesaikan Tugas         | ✅      |
| Daftar Tugas Selesai     | ✅      |
| Filter Tugas Selesai     | ✅      |
| Laporan Tugas            | ✅      |
| Unit Test / Feature Test | ✅      |

---

## Menjalankan Aplikasi

Install dependency:

```bash
composer install
```

Copy file environment:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

Migrasi database:

```bash
php artisan migrate
```

Menjalankan server:

```bash
php artisan serve
```

Menjalankan pengujian:

```bash
php artisan test
```

---

## Repository

Kode sumber aplikasi diunggah ke repositori GitHub publik sesuai ketentuan tugas UTS Pemrograman Web II.

---

## Hak Cipta

Kode sumber aplikasi ini dibuat oleh Bung Odoran Daeli pada 2026 untuk mengerjakan soal UTS Pemrograman Web II.

