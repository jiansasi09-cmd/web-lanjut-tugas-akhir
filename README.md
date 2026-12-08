# Tugas Akhir Pemrograman Web Lanjut

Universitas 17 Agustus 1945 Surabaya, Teknik Informatika, Gasal 2026/2027.
Dosen: Agus Hermanto, S.Kom., M.MT., Ph.D. | Mahasiswa: Jean Gabriel Perboyre Sasi / 1462300204

Empat aplikasi web berbasis HTML, CSS, JavaScript, PHP (PDO), dan MySQL, ditambah satu esai.

## Aplikasi Online
| No | Aplikasi | URL |
|---|---|---|
| 1 | Smart Campus Service | http://jean-rf-gd.gamer.gd/1-smart-campus/login.php |
| 2 | E-Commerce UMKM + Rekomendasi | http://jean-rf-gd.gamer.gd/2-ecommerce-umkm/index.php |
| 3 | Inventori & Gudang Multi Cabang | http://jean-rf-gd.gamer.gd/3-inventori-gudang/login.php |
| 4 | Monitoring & Pelaporan Kegiatan | http://jean-rf-gd.gamer.gd/4-monitoring-kegiatan/login.php |

## Akun Demo (password tiap akun berbeda, tercantum di laporan tugas akhir)
| Aplikasi | Akun |
|---|---|
| 1 | admin@kampus.test, dosen@kampus.test, mhs@kampus.test |
| 2 | admin@toko.test, pembeli@toko.test |
| 3 | admin@gudang.test, staff@gudang.test |
| 4 | admin@monitor.test, dosen@monitor.test |

## Struktur Repositori
```
shared/                 komponen bersama (koneksi DB, auth, layout, CSS, JS)
1-smart-campus/         aplikasi soal 1
2-ecommerce-umkm/       aplikasi soal 2
3-inventori-gudang/     aplikasi soal 3
4-monitoring-kegiatan/  aplikasi soal 4
database/               skema + data contoh (.sql) per aplikasi
docs/                   dokumen analisis, UML, ERD, UI/UX, pengujian, esai
```

## Dokumentasi
| Soal | Dokumen |
|---|---|
| 1 | [Analisis, UML (Use Case, Activity, Class), instalasi](docs/1-analisis-dan-perancangan.md) |
| 2 | [UI/UX dan logika rekomendasi](docs/2-UIUX-dan-logika-rekomendasi.md) |
| 3 | [ERD dan struktur database](docs/3-ERD-dan-struktur-database.md) |
| 4 | [Pengujian black box dan white box](docs/4-pengujian-black-box-white-box.md) |
| 5 | [Esai analisis dan rekomendasi](docs/5-essay-analisis-rekomendasi.md) |

## Instalasi Singkat
1. Buat database MySQL dan impor semua file di `database/` lewat phpMyAdmin (semua tabel berprefix berbeda sehingga dapat berbagi satu database).
2. Unggah `shared/` dan keempat folder aplikasi ke direktori publik hosting.
3. Isi kredensial di `shared/config.php` **hanya pada salinan di hosting** (jangan commit password asli).
4. FPDF 1.86 (`fpdf.php` + folder `font`) sudah disertakan di `shared/lib/` untuk ekspor PDF.
5. Aplikasi 4: pastikan folder `4-monitoring-kegiatan/uploads` dapat ditulis (chmod 755 atau 777 bila perlu) dan berkas `uploads/.htaccess` ikut terunggah agar file tidak bisa diakses langsung.
