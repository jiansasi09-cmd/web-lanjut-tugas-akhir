# Desain UI/UX dan Logika Rekomendasi: E-Commerce UMKM

## 1. Prinsip UI/UX
- **Sederhana & cepat:** alur belanja pendek: Katalog → Keranjang → Checkout → Bayar.
- **Responsif (CSS Grid/Flexbox):** kartu produk otomatis menyesuaikan lebar layar; menu menjadi tombol ☰ di layar kecil.
- **Konsisten:** satu palet (biru #2563eb sebagai warna aksi, hijau untuk aksi positif, merah untuk hapus/peringatan) dan komponen kartu, tombol, badge yang sama di semua halaman.
- **Umpan balik jelas:** badge status pesanan, pesan error stok, konfirmasi sebelum menghapus.

## 2. Alur pengguna
Pembeli: Beranda (cari/filter/urutkan) → + Keranjang → Ubah jumlah → Checkout (alamat, metode) → Simulasi pembayaran → Pesanan Saya.
Admin: Kelola Produk (tambah/ubah/hapus, stok) → Kelola Pesanan (ubah status; pembatalan mengembalikan stok).

## 3. Wireframe teks
```
[ Logo/Judul ]  Katalog | Keranjang (n) | Pesanan Saya | Masuk
[ Cari........ ][Kategori v][Urut v][Cari]
== Rekomendasi untuk Anda ==
[kartu][kartu][kartu][kartu]
== Semua Produk ==
[kartu] ... (grid responsif)
```
Kartu: ikon kategori, nama, deskripsi singkat, harga, stok, tombol + Keranjang.

## 4. Logika rekomendasi (fungsi `rekomendasi()` di `inc.php`)
Rekomendasi berbasis perilaku (histori pembelian), tiga lapis berurutan sampai 4 produk terkumpul:
1. **Co-occurrence ("yang membeli ini juga membeli"):** ambil produk yang pernah dibeli pengguna (pesanan tidak dibatalkan). Cari produk lain yang muncul dalam pesanan yang sama dengan produk-produk itu (oleh siapa pun), urutkan berdasarkan berapa kali muncul bersama. Produk yang sudah dibeli atau stoknya habis dikeluarkan.
2. **Kategori yang sama:** jika masih kurang, tambahkan produk baru dari kategori yang pernah dibeli.
3. **Terlaris (fallback):** jika pengguna belum punya histori atau slot masih kosong, isi dengan produk terlaris (total qty terjual terbanyak). Pengunjung yang belum login hanya mendapat lapis ini.

Contoh data demo: pembeli@toko.test membeli Keripik Tempe. Pelanggan lain yang membeli keripik tempe juga membeli Kopi Robusta (2 kali) dan Madu (1 kali), sehingga kopi dan madu direkomendasikan lebih dulu.

Kelebihan: sederhana, cepat, dihitung dengan SQL, tanpa model ML. Keterbatasan: cold start untuk pengguna baru dan kurang akurat pada data pesanan sedikit; pengembangan lanjut dapat memakai item-based collaborative filtering dengan normalisasi.
