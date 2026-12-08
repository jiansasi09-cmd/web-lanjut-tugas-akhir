CREATE TABLE IF NOT EXISTS sc_users(id INT AUTO_INCREMENT PRIMARY KEY,nama VARCHAR(100) NOT NULL,email VARCHAR(100) UNIQUE NOT NULL,password VARCHAR(255) NOT NULL,role ENUM('admin','dosen','mahasiswa') NOT NULL);
CREATE TABLE IF NOT EXISTS sc_layanan(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NOT NULL,jenis VARCHAR(40) NOT NULL,judul VARCHAR(150) NOT NULL,deskripsi TEXT,status ENUM('Diajukan','Diproses','Selesai','Ditolak') DEFAULT 'Diajukan',catatan VARCHAR(255),created_at DATETIME DEFAULT CURRENT_TIMESTAMP,updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,FOREIGN KEY(user_id) REFERENCES sc_users(id));
CREATE TABLE IF NOT EXISTS sc_notif(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NOT NULL,pesan VARCHAR(255) NOT NULL,dibaca TINYINT DEFAULT 0,created_at DATETIME DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(user_id) REFERENCES sc_users(id));
INSERT INTO sc_users(nama,email,password,role) VALUES
('Admin Kampus','admin@kampus.test','$2y$10$gZXvbSO7H0hSbFBtNHyU8.3F.DrMjn7AR84D6o8MG5I.E86c0XHQG','admin'),
('Dr. Dosen Contoh','dosen@kampus.test','$2y$10$PR3x7IR3RnB7sfzIIfJ8k.fRwrkkpJKx2kF9zYTyoKx8AmAknHDxW','dosen'),
('Mahasiswa Contoh','mhs@kampus.test','$2y$10$Wgqg36gFDH2YFv30qHCYSe4LZSkTSEWjmn0XnZTDni7j4EmEybXnO','mahasiswa');
