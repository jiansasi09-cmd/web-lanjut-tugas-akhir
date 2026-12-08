CREATE TABLE IF NOT EXISTS shop_users(id INT AUTO_INCREMENT PRIMARY KEY,nama VARCHAR(100) NOT NULL,email VARCHAR(100) UNIQUE NOT NULL,password VARCHAR(255) NOT NULL,role ENUM('admin','pembeli') NOT NULL DEFAULT 'pembeli');
CREATE TABLE IF NOT EXISTS shop_produk(id INT AUTO_INCREMENT PRIMARY KEY,nama VARCHAR(120) NOT NULL,kategori VARCHAR(30) NOT NULL,deskripsi TEXT,harga INT NOT NULL,stok INT NOT NULL DEFAULT 0);
CREATE TABLE IF NOT EXISTS shop_pesanan(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NOT NULL,total INT NOT NULL,status ENUM('Menunggu Pembayaran','Dibayar','Dikirim','Selesai','Dibatalkan') DEFAULT 'Menunggu Pembayaran',metode VARCHAR(30),alamat VARCHAR(255),created_at DATETIME DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(user_id) REFERENCES shop_users(id));
CREATE TABLE IF NOT EXISTS shop_item(id INT AUTO_INCREMENT PRIMARY KEY,pesanan_id INT NOT NULL,produk_id INT NOT NULL,qty INT NOT NULL,harga INT NOT NULL,FOREIGN KEY(pesanan_id) REFERENCES shop_pesanan(id),FOREIGN KEY(produk_id) REFERENCES shop_produk(id));
INSERT INTO shop_users(id,nama,email,password,role) VALUES(1,'Admin Toko','admin@toko.test','$6$hyP2j0Jl.pyi.dwB$7X1OgE3pimeDItBwc1n3ZS.HIIkMXWLtYGf4/tvbtRiPy5n7ydP0G/LoZw3/n4WGzq.jM6MZ83BLc3LD5O.hG1','admin'),(2,'Pembeli Contoh','pembeli@toko.test','$6$hyP2j0Jl.pyi.dwB$7X1OgE3pimeDItBwc1n3ZS.HIIkMXWLtYGf4/tvbtRiPy5n7ydP0G/LoZw3/n4WGzq.jM6MZ83BLc3LD5O.hG1','pembeli'),(3,'Budi','budi@toko.test','$6$hyP2j0Jl.pyi.dwB$7X1OgE3pimeDItBwc1n3ZS.HIIkMXWLtYGf4/tvbtRiPy5n7ydP0G/LoZw3/n4WGzq.jM6MZ83BLc3LD5O.hG1','pembeli'),(4,'Sari','sari@toko.test','$6$hyP2j0Jl.pyi.dwB$7X1OgE3pimeDItBwc1n3ZS.HIIkMXWLtYGf4/tvbtRiPy5n7ydP0G/LoZw3/n4WGzq.jM6MZ83BLc3LD5O.hG1','pembeli');
INSERT INTO shop_produk(id,nama,kategori,deskripsi,harga,stok) VALUES
(1,'Keripik Tempe Renyah','Makanan','Keripik tempe khas Malang, gurih dan renyah, tanpa pengawet.',25000,40),
(2,'Sambal Roa Pedas','Makanan','Sambal ikan roa homemade, cocok untuk teman makan nasi.',30000,30),
(3,'Kopi Robusta Lokal 250g','Minuman','Biji kopi robusta sangrai medium dari petani lokal Jawa Timur.',55000,25),
(4,'Madu Hutan Murni 500ml','Minuman','Madu hutan asli tanpa campuran gula.',85000,20),
(5,'Kemeja Batik Tulis','Fashion','Batik tulis pengrajin lokal dengan motif khas Madura.',250000,10),
(6,'Tas Anyaman Pandan','Kerajinan','Tas anyaman pandan buatan tangan, ringan dan kuat.',120000,15),
(7,'Vas Gerabah Tradisional','Kerajinan','Gerabah buatan pengrajin, cocok untuk dekorasi rumah.',90000,12),
(8,'Kerupuk Udang Sidoarjo','Makanan','Kerupuk udang asli Sidoarjo, 250g.',20000,50);
INSERT INTO shop_pesanan(id,user_id,total,status,metode,alamat) VALUES(1,3,105000,'Selesai','Transfer Bank','Surabaya'),(2,4,165000,'Selesai','E-Wallet','Malang'),(3,4,370000,'Selesai','COD','Malang'),(4,2,25000,'Selesai','COD','Surabaya');
INSERT INTO shop_item(pesanan_id,produk_id,qty,harga) VALUES(1,1,2,25000),(1,3,1,55000),(2,1,1,25000),(2,3,1,55000),(2,4,1,85000),(3,5,1,250000),(3,6,1,120000),(4,1,1,25000);
