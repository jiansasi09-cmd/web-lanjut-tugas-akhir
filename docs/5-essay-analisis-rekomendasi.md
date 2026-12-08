---
title: "Tantangan dan Rekomendasi Pengembangan Aplikasi Web Skala Perusahaan/Institusi"
author: "Jean Gabriel Perboyre Sasi | NIM 1462300204 | Pemrograman Web Lanjut, Universitas 17 Agustus 1945 Surabaya"
---

## Pendahuluan

Aplikasi web kini menjadi tulang punggung layanan perusahaan dan institusi, mulai dari layanan akademik, perdagangan elektronik, hingga pengelolaan gudang. Berbeda dengan aplikasi skala kecil, sistem pada skala institusi melayani banyak peran pengguna, menyimpan data sensitif, dan dituntut selalu tersedia. Esai ini menganalisis tantangan utama pengembangannya, yaitu keamanan, performa, skalabilitas, dan pengalaman pengguna (UX), lalu merumuskan rekomendasi arsitektur, teknologi, dan praktik terbaik, termasuk peran JavaScript, PHP, HTML, dan CSS. Analisis ini juga merefleksikan pengalaman penulis membangun empat aplikasi pada tugas akhir ini: layanan kampus, e-commerce UMKM, inventori multi cabang, dan monitoring kegiatan.

## Tantangan Pengembangan Saat Ini

### Keamanan

Keamanan merupakan tantangan paling mendesak karena lanskap kerentanan terus bergeser. Masue et al. (2024), melalui tinjauan sistematis atas studi kerentanan sistem berbasis web periode 2012--2021, menunjukkan bahwa peringkat kerentanan tidak statis, prevalensinya berubah seiring waktu, dan peringkat yang disusun OWASP serta CWE dapat berbeda. Implikasinya, pengembang tidak dapat berpegang pada satu daftar tetap; keamanan harus diperlakukan sebagai proses berkelanjutan.

Qadir et al. (2025) menguji 75 aplikasi web nyata menggunakan empat alat *static application security testing* (SAST) dan lima alat *dynamic application security testing* (DAST). Hasilnya, setiap pendekatan unggul pada kategori OWASP Top 10:2021 yang berbeda. DAST lebih efektif untuk kategori seperti *broken access control* dan *insecure design*, SAST lebih efektif untuk kegagalan autentikasi, sedangkan injeksi dan salah konfigurasi terdeteksi oleh kedua pendekatan. Temuan penting lainnya, tidak satu pun alat mampu mendeteksi kegagalan pencatatan dan pemantauan (*logging and monitoring*), padahal aspek ini sangat relevan bagi institusi yang wajib dapat menelusuri insiden.

### Performa dan Skalabilitas

Beban pada aplikasi institusi bersifat musiman, misalnya pendaftaran mahasiswa baru atau periode penutupan laporan. Blinowski et al. (2022) membandingkan arsitektur monolit dan microservice pada aplikasi web referensi. Pada satu mesin, versi monolit berkinerja lebih baik daripada versi microservice, dan penambahan jumlah instance melewati titik tertentu justru menurunkan performa. Temuan ini menantang anggapan bahwa microservice otomatis lebih cepat dan lebih skalabel. Krzysztoń et al. (2025) menegaskan pentingnya evaluasi empiris dengan membandingkan microservice dan *modular monolith* dari sisi infrastruktur, komunikasi antarkomponen, dan penskalaan horizontal melalui uji beban. Dengan demikian, keputusan arsitektur seharusnya didasarkan pada pengukuran, bukan tren.

### Pengalaman Pengguna (UX)

Aplikasi institusi digunakan oleh kelompok yang beragam, seperti admin, dosen, mahasiswa, dan staf gudang, pada perangkat yang beragam pula. Antarmuka yang tidak responsif, alur yang panjang, atau umpan balik yang tidak jelas menurunkan tingkat adopsi meskipun fungsi sistem sudah benar. Pada keempat aplikasi tugas akhir ini, tantangan tersebut dijawab dengan tata letak responsif, penanda status berwarna, notifikasi, dan alur kerja yang pendek. Tantangan UX juga saling terkait dengan performa: halaman yang lambat dipersepsikan sebagai sistem yang buruk.

## Rekomendasi

### Arsitektur

Penulis merekomendasikan *modular monolith* berlapis, yaitu pemisahan lapisan presentasi, logika bisnis, dan akses data dengan batas modul yang jelas. Pendekatan ini sederhana dioperasikan oleh tim kecil, tetapi tetap membuka jalan untuk memecah modul menjadi layanan terpisah bila uji beban menunjukkan kebutuhan tersebut, sejalan dengan temuan Blinowski et al. (2022) dan Krzysztoń et al. (2025). Peningkatan skalabilitas sebaiknya dimulai dari langkah yang murah: indeks basis data, *pagination*, *caching*, dan pemisahan beban baca dan tulis. Untuk integritas data, transaksi basis data dengan penguncian baris, seperti pada modul stok dan checkout di tugas ini, mencegah kondisi balapan dan stok negatif.

### Peran Teknologi

*HTML* menyediakan struktur semantik, formulir tervalidasi, dan dasar aksesibilitas. *CSS* menangani desain responsif melalui Grid dan Flexbox serta konsistensi visual tanpa beban skrip. *JavaScript* memberi interaktivitas sisi klien, misalnya notifikasi berkala, peringatan stok minimum, dan visualisasi progres, tetapi validasi di sisi klien tidak boleh menggantikan validasi server, dan data dinamis harus di-*escape* sebelum ditampilkan agar tidak membuka celah XSS. *PHP* menjalankan logika sisi server: autentikasi, otorisasi berbasis peran, pengolahan transaksi, dan ekspor laporan. Di sisi PHP, praktik minimum meliputi *prepared statement* melalui PDO, *password hashing*, token CSRF, dan *escape* keluaran. Basis data relasional dengan normalisasi dan *foreign key* menjaga konsistensi data.

### Pengalaman Pengguna

Untuk UX, penulis menyarankan pendekatan *mobile-first* dengan CSS responsif, alur tugas yang pendek, pesan galat yang jelas, serta konfirmasi sebelum aksi yang merusak data, seperti penghapusan. JavaScript sebaiknya diterapkan secara progresif (*progressive enhancement*): fungsi inti tetap berjalan melalui HTML dan PHP, sedangkan JavaScript menambah kenyamanan seperti pembaruan otomatis dan grafik. Terakhir, antarmuka perlu diuji bersama pengguna nyata dari setiap peran agar hambatan penggunaan ditemukan sebelum aplikasi diluncurkan secara luas.

### Praktik Terbaik Keamanan dan Pengembangan

Berdasarkan Qadir et al. (2025), pengujian keamanan sebaiknya menggabungkan SAST dan DAST sejak awal siklus pengembangan, karena masing-masing menutup kelemahan yang lain, dan idealnya diotomatisasi dalam alur CI/CD. Hak akses harus ditegakkan di server pada setiap permintaan, bukan hanya disembunyikan di antarmuka. Unggahan berkas perlu dibatasi dengan daftar tipe yang diizinkan, ukuran maksimum, nama acak, dan penyimpanan yang tidak dapat diakses langsung. Karena alat otomatis belum mendeteksi kegagalan pencatatan dan pemantauan, pengembang perlu merancang log aktivitas penting secara eksplisit. Mengingat kerentanan terus berubah (Masue et al., 2024), komponen pihak ketiga harus diperbarui berkala dan daftar periksa keamanan ditinjau ulang. Praktik pendukung lain mencakup kontrol versi, dokumentasi perancangan (UML dan ERD), pengujian *black box* dan *white box*, serta pemisahan kredensial dari repositori kode.

## Penutup

Pengembangan aplikasi web skala institusi tidak cukup hanya dengan fitur yang berfungsi. Keamanan perlu dikelola sebagai proses berkelanjutan, arsitektur dipilih berdasarkan bukti pengukuran, dan UX dirancang untuk beragam pengguna. Kombinasi HTML, CSS, JavaScript, dan PHP dalam arsitektur modular, disertai praktik keamanan yang disiplin, memberikan fondasi yang aman, andal, dan mudah dikembangkan di masa depan.

## Daftar Pustaka

Blinowski, G., Ojdowska, A., & Przybyłek, A. (2022). Monolithic vs. microservice architecture: A performance and scalability evaluation. *IEEE Access, 10*, 20357--20374. https://doi.org/10.1109/ACCESS.2022.3152803

Krzysztoń, Ł., Łatwiński, K., & Plechawska-Wójcik, M. (2025). Comparative analysis of selected aspects of web application architectures. *Journal of Computer Sciences Institute, 34*, 81--88. https://doi.org/10.35784/jcsi.6733

Masue, W. G., Ngondya, D., & Kondo, T. S. (2024). Quantifying vulnerabilities: A systematic review of the state-of-the-art web-based systems. *Journal of ICT Systems, 2*(1), 72--86. https://doi.org/10.56279/jicts.v2i1.51

Qadir, S., Waheed, E., Khanum, A., & Jehan, S. (2025). Comparative evaluation of approaches & tools for effective security testing of web applications. *PeerJ Computer Science, 11*, e2821. https://doi.org/10.7717/peerj-cs.2821
