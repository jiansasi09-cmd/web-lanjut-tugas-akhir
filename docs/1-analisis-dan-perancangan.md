---
title: "Smart Campus Service: Analisis Kebutuhan dan Perancangan Sistem"
author: "Jean Gabriel Perboyre Sasi | NIM 1462300204 | Pemrograman Web Lanjut, Universitas 17 Agustus 1945 Surabaya"
---

# 1. Analisis Kebutuhan

## 1.1 Latar Belakang dan Tujuan
Layanan akademik dan non-akademik di kampus (surat keterangan, permohonan data, keluhan) umumnya diajukan secara manual sehingga status permohonan sulit dipantau dan penanganannya tidak terdokumentasi. **Smart Campus Service** adalah aplikasi web yang memusatkan pengajuan layanan, memungkinkan pelacakan status secara berkala, dan memberi notifikasi kepada pihak terkait.

Tujuan: (1) mempermudah pengajuan layanan oleh mahasiswa dan dosen, (2) mempercepat pemrosesan oleh admin dan dosen, (3) menyediakan transparansi status dan statistik, (4) menyediakan laporan yang dapat dicetak sebagai PDF.

## 1.2 Ruang Lingkup
Dalam cakupan: autentikasi dan hak akses, pengajuan layanan, tracking status, notifikasi, dashboard statistik, ekspor laporan PDF. Di luar cakupan: pendaftaran akun mandiri (akun dibuat admin lewat basis data), unggah lampiran, dan integrasi dengan sistem akademik lain.

## 1.3 Aktor dan Hak Akses
| Aktor | Hak akses |
|---|---|
| Mahasiswa | Login, mengajukan layanan, melihat tracking layanan miliknya, menerima notifikasi, melihat dashboard (data sendiri), ekspor laporan data sendiri |
| Dosen | Seperti mahasiswa; juga melihat seluruh antrean layanan dan dapat mengubah status menjadi *Diproses* |
| Admin | Melihat seluruh layanan, mengubah status (Diajukan, Diproses, Selesai, Ditolak) disertai catatan, menerima notifikasi pengajuan baru, ekspor laporan seluruh data |

## 1.4 Kebutuhan Fungsional
| ID | Kebutuhan |
|---|---|
| F-01 | Sistem menyediakan login dengan email dan password serta logout. |
| F-02 | Sistem membatasi akses halaman berdasarkan peran (Admin, Dosen, Mahasiswa). |
| F-03 | Mahasiswa dan dosen dapat mengajukan layanan (jenis, judul, deskripsi). |
| F-04 | Pengguna dapat melihat daftar layanan miliknya beserta status dan catatan. |
| F-05 | Admin dan dosen dapat melihat seluruh layanan; admin mengubah status dan mengisi catatan, dosen dapat memproses. |
| F-06 | Sistem mengirim notifikasi ke admin saat ada pengajuan baru dan ke pemohon saat status berubah. |
| F-07 | Notifikasi ditampilkan melalui JavaScript (polling tiap 5 detik) tanpa memuat ulang halaman. |
| F-08 | Dashboard menampilkan statistik jumlah layanan per status. |
| F-09 | Sistem mengekspor laporan layanan dalam format PDF (PHP + FPDF). |

## 1.5 Kebutuhan Non-Fungsional
| ID | Kategori | Kebutuhan |
|---|---|---|
| NF-01 | Keamanan | Password disimpan sebagai hash; kueri memakai prepared statement (PDO); formulir dilindungi token CSRF; keluaran di-escape untuk mencegah XSS. |
| NF-02 | Kegunaan | Antarmuka responsif dan dapat dipakai di ponsel maupun desktop. |
| NF-03 | Ketersediaan | Aplikasi dapat diakses online melalui URL aktif. |
| NF-04 | Pemeliharaan | Kode terstruktur (folder `shared` untuk komponen bersama) dan disimpan di GitHub. |
| NF-05 | Kompatibilitas | Berjalan di PHP 7.4 atau lebih baru dan MySQL/MariaDB. |

## 1.6 Teknologi
HTML (struktur), CSS (tampilan responsif), JavaScript (notifikasi, animasi progres), PHP + PDO (logika server), MySQL (penyimpanan), FPDF (PDF), GitHub (kontrol versi), InfinityFree (hosting).

## 1.7 Struktur Basis Data
| Tabel | Kolom utama | Fungsi |
|---|---|---|
| sc_users | id, nama, email, password, role | Akun dan peran |
| sc_layanan | id, user_id, jenis, judul, deskripsi, status, catatan, created_at, updated_at | Pengajuan layanan |
| sc_notif | id, user_id, pesan, dibaca, created_at | Notifikasi pengguna |

Relasi: satu pengguna dapat memiliki banyak layanan dan banyak notifikasi (`sc_layanan.user_id` dan `sc_notif.user_id` merujuk ke `sc_users.id`).

# 2. Perancangan (UML)

## 2.1 Use Case Diagram
![Use Case Diagram](img/usecase.png)

| Use case | Aktor | Deskripsi singkat |
|---|---|---|
| Login / Logout | Semua | Masuk dan keluar sistem. |
| Ajukan Layanan | Mahasiswa, Dosen | Mengisi dan mengirim permohonan layanan. |
| Lihat Tracking Status | Mahasiswa, Dosen | Memantau status layanan miliknya. |
| Terima Notifikasi | Semua | Menerima pemberitahuan di layar. |
| Lihat Dashboard Statistik | Semua | Melihat jumlah layanan per status. |
| Proses Layanan | Dosen | Menandai layanan sebagai Diproses. |
| Ubah Status & Beri Catatan | Admin | Menetapkan status akhir dan catatan. |
| Kirim Notifikasi | (internal) | Dipicu pengajuan dan perubahan status. |
| Ekspor Laporan PDF | Semua | Mengunduh laporan layanan. |

## 2.2 Activity Diagram: Pengajuan hingga Penyelesaian Layanan
![Activity Diagram](img/activity.png)

## 2.3 Class Diagram
![Class Diagram](img/class.png)

Kelas `Admin`, `Dosen`, dan `Mahasiswa` merupakan spesialisasi `User` yang dibedakan oleh atribut `role`. `Layanan` dan `Notifikasi` masing-masing dimiliki satu `User` (multiplisitas 1 ke banyak). `Laporan` memakai data `Layanan` untuk menghasilkan PDF.

# 3. Dokumentasi Instalasi

## 3.1 Prasyarat
Hosting atau server dengan PHP 7.4+ dan MySQL/MariaDB, akses phpMyAdmin, FileZilla (atau File Manager hosting), dan berkas FPDF.

## 3.2 Langkah
1. **Siapkan database.** Buat database MySQL di panel hosting dan catat host, nama database, user, dan password.
2. **Impor skema.** Buka phpMyAdmin, pilih database, tab *Import*, pilih `database/1-smart-campus.sql`, klik *Import*. Tiga tabel `sc_*` dan tiga akun demo akan dibuat.
3. **Unggah berkas.** Unggah folder `shared` dan `1-smart-campus` ke direktori publik (`htdocs`).
4. **FPDF.** Pastikan `fpdf.php` dan folder `font` ikut terunggah di `htdocs/shared/lib/` (sudah disertakan di repositori).
5. **Atur koneksi.** Edit `htdocs/shared/config.php` di hosting dan isi `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`. Jangan menyimpan password asli di repositori publik.
6. **Akses aplikasi.** Buka `http://<domain>/1-smart-campus/login.php`.

## 3.3 Akun Demo
| Peran | Email | Password |
|---|---|---|
| Admin | admin@kampus.test | (lihat laporan) |
| Dosen | dosen@kampus.test | (lihat laporan) |
| Mahasiswa | mhs@kampus.test | (lihat laporan) |

Setiap akun memiliki password berbeda. Untuk database yang sudah terpasang, jalankan `database/ubah-password-akun-demo.sql`.

## 3.4 Pemecahan Masalah
| Gejala | Penyebab umum |
|---|---|
| Halaman kosong | `shared/config.php` atau `shared/db.php` belum terunggah |
| *Access denied for user* | Password atau user database salah |
| *Unknown database* | Nama database salah |
| Laporan tampil sebagai halaman cetak | FPDF belum ada di `shared/lib` |
| PDF error | Folder `font` FPDF tidak berada di sebelah `fpdf.php` |

## 3.5 Skenario Pengujian Singkat
Masuk sebagai mahasiswa dan ajukan layanan; masuk sebagai admin dan pastikan notifikasi muncul; ubah status menjadi *Diproses* lalu *Selesai*; masuk kembali sebagai mahasiswa dan pastikan status berubah; unduh laporan PDF dari menu Laporan.
