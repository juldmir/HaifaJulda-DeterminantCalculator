# Linear Quest

Aplikasi web interaktif untuk pembelajaran dan perhitungan determinan, adjoin, serta invers matriks dengan penyajian langkah-langkah penyelesaian.

**Project Akhir Mata Kuliah Aljabar Linier**  
Teknik Informatika — Kelas C  


**Haifa Julda Almira | 140810250071**

---

## 1. Deskripsi Proyek

### Latar Belakang

Determinan, adjoin, dan invers merupakan konsep Aljabar Linier yang saling berkaitan dalam penyelesaian matriks. Proses perhitungannya melibatkan beberapa tahapan, seperti menentukan determinan, minor, kofaktor, hingga membentuk matriks adjoin dan invers. Oleh karena itu, diperlukan pemahaman dan ketelitian dalam setiap tahap perhitungan

Linear Quest dikembangkan sebagai aplikasi web yang menggabungkan media pembelajaran dan kalkulator matriks. Aplikasi ini memungkinkan pengguna mempelajari konsep, melakukan perhitungan, serta melihat tahapan penyelesaian hingga memperoleh hasil akhir.

### Tujuan

- Menerapkan konsep Aljabar Linier dalam aplikasi berbasis web.
- Mempermudah perhitungan determinan, adjoin, dan invers matriks.
- Menampilkan tahapan penyelesaian untuk membantu pemahaman konsep.
- Menyediakan media pembelajaran yang interaktif.

## 2. Fungsionalitas Aplikasi

| Halaman | Fitur | Deskripsi |
|---|---|---|
| Beranda | Menu utama | Menampilkan navigasi aplikasi. |
| Materi | Pembelajaran | Menyajikan materi Sarrus, minor, kofaktor, ekspansi kofaktor, adjoin, dan invers beserta contoh interaktif. |
| Kalkulator 2×2 | Determinan | Menghitung determinan menggunakan rumus langsung atau ekspansi kofaktor. |
| Kalkulator 3×3 | Determinan | Menghitung determinan menggunakan metode Sarrus atau ekspansi kofaktor. |
| Adjoin & Invers | Perhitungan matriks | Menghitung minor, kofaktor, adjoin, dan invers untuk matriks ordo 2×2 dan 3×3. |
| Pendukung | Input matriks | Menerima bilangan bulat, desimal, dan pecahan. |
| Pendukung | Contoh & Acak | Mengisi elemen matriks secara otomatis. |
| Pendukung | Validasi | Memeriksa input dan menangani data yang tidak valid. |
| Pendukung | Langkah perhitungan | Menampilkan proses penyelesaian secara bertahap. |
| Pendukung | Verifikasi invers | Memeriksa hasil perkalian \(A · A⁻¹ = I). |

## 3. Alur Aplikasi

1. Pengguna membuka aplikasi melalui browser.
2. Pengguna memilih halaman Materi atau kalkulator.
3. Pengguna memasukkan elemen matriks atau menggunakan fitur Contoh dan Acak.
4. Pengguna memilih metode perhitungan jika tersedia.
5. Sistem memproses input dan menampilkan hasil beserta langkah penyelesaiannya.

## 4. Konsep Aljabar Linier yang Diterapkan

| Konsep | Penerapan |
|---|---|
| Matriks Persegi | Input matriks ordo 2×2 dan 3×3. |
| Determinan | Menentukan nilai determinan matriks. |
| Metode Sarrus | Perhitungan determinan matriks 3×3. |
| Minor | Menghitung determinan matriks hasil penghapusan satu baris dan kolom. |
| Kofaktor | Menentukan nilai minor berdasarkan faktor tanda. |
| Ekspansi Kofaktor | Menghitung determinan melalui satu baris atau kolom. |
| Transpos | Menukar posisi baris dan kolom. |
| Adjoin | Membentuk transpos matriks kofaktor. |
| Invers | Menghitung matriks kebalikan menggunakan determinan dan adjoin. |
| Singular dan Nonsingular | Menentukan keberadaan invers berdasarkan nilai determinan. |
| Perkalian Matriks | Memverifikasi hasil invers menggunakan matriks identitas. |

## 5. Struktur Program dan Arsitektur

Aplikasi menggunakan pola **Model-View-Controller (MVC)** dari Laravel dengan pemisahan antara logika perhitungan dan tampilan.

### Komponen Program

| Komponen | Fungsi |
|---|---|
| Controller | Menerima input, memanggil Service, dan mengirim hasil ke View. |
| Service | Menangani algoritma perhitungan matriks. |
| Routes | Mengatur alamat halaman dan permintaan aplikasi. |
| View | Menampilkan halaman, input, hasil, dan langkah perhitungan. |
| CSS & JavaScript | Mengatur tampilan dan interaksi pengguna. |

### Alur Pemrosesan Data

```text
Browser
   |
   v
Routes (web.php)
   |
   v
LinearController
   |
   v
LinearAlgebra (Service)
   |
   v
Hasil + Langkah Perhitungan
   |
   v
View (Blade)
   |
   v
Browser
```

## 6. Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP 8.4+ | Bahasa pemrograman utama. |
| Laravel 13 | Framework aplikasi web. |
| Blade | Template halaman. |
| HTML | Struktur halaman. |
| CSS | Tampilan aplikasi. |
| JavaScript | Interaksi halaman. |
| Visual Studio Code | IDE pengembangan. |
| Git & GitHub | Version control dan pengelolaan repository. |


## 7. Struktur Folder Proyek

```text
linear-quest-app/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── LinearController.php
│   └── Services/
│       └── LinearAlgebra.php
│
├── routes/
│   └── web.php
│
├── resources/
│   └── views/
│       ├── layout.blade.php
│       ├── home.blade.php
│       ├── materi.blade.php
│       ├── det.blade.php
│       ├── inv.blade.php
│       └── partials/
│           ├── grid.blade.php
│           ├── matrix.blade.php
│           └── steps.blade.php
│
├── public/
│   ├── css/
│   │   └── quest.css
│   └── js/
│       └── quest.js
│
└── README.md
```

## 8. Cara Menjalankan Aplikasi

### Prasyarat

- PHP 8.4.1 atau lebih baru.
- Composer jika folder `vendor/` belum tersedia.

### Dari File ZIP

Folder `vendor/` dan file `.env` sudah disertakan, sehingga aplikasi bisa langsung dijalankan tanpa `composer install`:

```bash
cd linear-quest-app
php artisan serve
```

Buka aplikasi melalui http://localhost:8000.

### Dari Clone Repository

```bash
git clone <url-repository>
cd linear-quest-app
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Akses http://localhost:8000 melalui browser.

## 9. Pengujian dan Keterbatasan

### Pengujian

Pengujian mencakup:

- Perhitungan determinan 2×2 dan 3×3.
- Metode Sarrus dan ekspansi kofaktor.
- Perhitungan minor, kofaktor, dan adjoin.
- Perhitungan invers matriks nonsingular.
- Deteksi matriks singular dan nonsingular.
- Verifikasi hasil invers.
- Validasi input matriks.

### Keterbatasan

- Antarmuka mendukung matriks ordo 2×2 dan 3×3.
- Metode Operasi Baris Elementer (OBE) belum diimplementasikan.

---

