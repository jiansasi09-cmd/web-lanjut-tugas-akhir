# Dokumentasi Pengujian: Monitoring & Pelaporan Kegiatan

Isi kolom **Hasil Aktual** dan **Status (Lulus/Gagal)** setelah menjalankan setiap skenario di aplikasi online.

## A. Pengujian Black Box
| ID | Fitur | Skenario / Input | Hasil yang Diharapkan | Hasil Aktual | Status |
|---|---|---|---|---|---|
| BB-01 | Login | Email & password benar | Masuk ke dashboard | | |
| BB-02 | Login | Password salah | Muncul pesan "Email atau password salah" | | |
| BB-03 | Akses | Buka detail.php tanpa login | Diarahkan ke login | | |
| BB-04 | Tambah kegiatan | Semua kolom valid | Data tersimpan, halaman detail tampil | | |
| BB-05 | Tambah kegiatan | Tanggal selesai < tanggal mulai | Pesan kesalahan tanggal, data tidak tersimpan | | |
| BB-06 | Edit kegiatan | Pelaksana mengedit kegiatan milik pelaksana lain | Ditolak (403) | | |
| BB-07 | Hapus kegiatan | Admin menghapus kegiatan | Kegiatan, dokumen, dan riwayat terhapus | | |
| BB-08 | Upload | Unggah PDF 1 MB (Proposal) | Dokumen muncul di daftar | | |
| BB-09 | Upload | Unggah file .php / .exe | Ditolak "Tipe file tidak diizinkan" | | |
| BB-10 | Upload | Unggah file > 5 MB | Ditolak "Ukuran file maksimal 5 MB" | | |
| BB-11 | Upload | Jenis Foto dengan file PDF | Ditolak "Foto harus berformat JPG/PNG" | | |
| BB-12 | Progres | Geser ke 60% lalu simpan | Progress bar 60%, riwayat bertambah | | |
| BB-13 | Progres | Set 100% | Status otomatis Selesai | | |
| BB-14 | Dashboard | Buka dashboard | Statistik, grafik batang & donat, progress bar tampil | | |
| BB-15 | Filter | Filter jenis "Penelitian" | Hanya kegiatan penelitian tampil | | |
| BB-16 | Ekspor PDF | Klik Ekspor PDF | File PDF terbuka, teks tidak menimpa | | |
| BB-17 | Ekspor Excel | Klik Ekspor Excel | File .xls terunduh dan bisa dibuka | | |
| BB-18 | Akses file | Buka langsung /uploads/namafile | Ditolak (403); hanya bisa lewat unduh.php setelah login | | |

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
