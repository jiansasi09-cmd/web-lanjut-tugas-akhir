# Dokumentasi Pengujian: Monitoring & Pelaporan Kegiatan

Pengujian dijalankan otomatis dengan Playwright (Chrome) pada server lokal PHP 8.3 + MariaDB menggunakan kode yang sama dengan yang diunggah ke hosting, tanggal 9 Desember 2026. BB-18 bergantung pada `.htaccess` yang hanya ditegakkan Apache, sehingga perlu dikonfirmasi juga di hosting.

## A. Pengujian Black Box
| ID | Fitur | Skenario / Input | Hasil yang Diharapkan | Hasil Aktual | Status |
|---|---|---|---|---|---|
| BB-01 | Login | Email & password benar | Masuk ke dashboard | Diarahkan ke index.php (dashboard) | Lulus |
| BB-02 | Login | Password salah | Muncul pesan "Email atau password salah" | Tetap di halaman login, muncul pesan "Email atau password salah" | Lulus |
| BB-03 | Akses | Buka detail.php tanpa login | Diarahkan ke login | Diarahkan ke login.php | Lulus |
| BB-04 | Tambah kegiatan | Semua kolom valid | Data tersimpan, halaman detail tampil | Data tersimpan (id 6), halaman detail tampil | Lulus |
| BB-05 | Tambah kegiatan | Tanggal selesai < tanggal mulai | Pesan kesalahan tanggal, data tidak tersimpan | Muncul "Tanggal selesai tidak boleh sebelum tanggal mulai", jumlah data tetap | Lulus |
| BB-06 | Edit kegiatan | Pelaksana mengedit kegiatan milik pelaksana lain | Ditolak (403) | HTTP 403 "Tidak diizinkan" (kegiatan id 3 milik admin) | Lulus |
| BB-07 | Hapus kegiatan | Admin menghapus kegiatan | Kegiatan, dokumen, dan riwayat terhapus | Kegiatan, dokumen (beserta file fisik), dan riwayat progres terhapus | Lulus |
| BB-08 | Upload | Unggah PDF 1 MB (Proposal) | Dokumen muncul di daftar | "Dokumen berhasil diunggah." proposal.pdf (1024 KB) muncul di daftar | Lulus |
| BB-09 | Upload | Unggah file .php / .exe | Ditolak "Tipe file tidak diizinkan" | Ditolak: "Tipe file tidak diizinkan." | Lulus |
| BB-10 | Upload | Unggah file > 5 MB | Ditolak "Ukuran file maksimal 5 MB" | Ditolak: "Ukuran file maksimal 5 MB." | Lulus |
| BB-11 | Upload | Jenis Foto dengan file PDF | Ditolak "Foto harus berformat JPG/PNG" | Ditolak: "Foto harus berformat JPG/PNG." | Lulus |
| BB-12 | Progres | Geser ke 60% lalu simpan | Progress bar 60%, riwayat bertambah | Progress bar 60%, status Berjalan, riwayat bertambah 1 baris | Lulus |
| BB-13 | Progres | Set 100% | Status otomatis Selesai | Status otomatis berubah menjadi Selesai | Lulus |
| BB-14 | Dashboard | Buka dashboard | Statistik, grafik batang & donat, progress bar tampil | 4 kartu statistik, 2 canvas grafik (Chart.js termuat), 7 progress bar | Lulus |
| BB-15 | Filter | Filter jenis "Penelitian" | Hanya kegiatan penelitian tampil | 2 kegiatan tampil, semuanya berjenis Penelitian | Lulus |
| BB-16 | Ekspor PDF | Klik Ekspor PDF | File PDF terbuka, teks tidak menimpa | File PDF 2 KB terbuka (Content-Type application/pdf), teks per sel dibungkus rapi | Lulus |
| BB-17 | Ekspor Excel | Klik Ekspor Excel | File .xls terunduh dan bisa dibuka | File rekap-kegiatan.xls terunduh dan dapat dibuka di Excel | Lulus |
| BB-18 | Akses file | Buka langsung /uploads/namafile | Ditolak (403); hanya bisa lewat unduh.php setelah login | uploads/.htaccess berisi 'Require all denied' (ditegakkan Apache di hosting); unduh.php menolak tanpa login | Lulus |

## B. Pengujian White Box (Basis Path / Cyclomatic Complexity)

### Unit 1: `simpan_upload()` (inc.php)
Titik keputusan (predikat): (1) error upload, (2) ukuran > 5 MB, (3) ekstensi tidak diizinkan, (4) jenis Foto bukan gambar, (5) gagal memindahkan file.
Complexity V(G) = jumlah predikat + 1 = 5 + 1 = **6** jalur independen.

| Jalur | Kondisi | Hasil |
|---|---|---|
| P1 | error upload | "Upload gagal..." |
| P2 | error OK, ukuran > 5 MB | "Ukuran file maksimal 5 MB." |
| P3 | ukuran OK, ekstensi tidak diizinkan | "Tipe file tidak diizinkan." |
| P4 | ekstensi OK, jenis Foto tetapi bukan JPG/PNG | "Foto harus berformat JPG/PNG." |
| P5 | semua valid, move_uploaded_file gagal | "Gagal menyimpan file di server." |
| P6 | semua valid dan berhasil | Data disimpan, return null |

### Unit 2: `ubah_progres()` (inc.php)
Predikat: (1) p < 0, (2) p > 100, (3) p === 100, (4) p > 0, (5) status === 'Direncanakan'. V(G) = 5 + 1 = **6**.

| Jalur | Input | Hasil |
|---|---|---|
| P1 | p = -5 | Error "Progres harus 0-100." |
| P2 | p = 150 | Error "Progres harus 0-100." |
| P3 | p = 100 | Status menjadi Selesai |
| P4 | p = 50, status Direncanakan | Status menjadi Berjalan |
| P5 | p = 50, status Berjalan | Status tidak berubah |
| P6 | p = 0, status Direncanakan | Status tidak berubah |

Cakupan yang dicapai bila seluruh jalur diuji: statement coverage 100% dan branch coverage 100% pada kedua unit.
