-- Mengganti password akun demo agar setiap akun berbeda.
-- Jalankan sekali di phpMyAdmin (tab SQL) pada database hosting yang SUDAH berisi data.
-- Hanya berisi hash bcrypt; password asli tercantum di laporan tugas akhir.

UPDATE sc_users SET password='$2y$10$gZXvbSO7H0hSbFBtNHyU8.3F.DrMjn7AR84D6o8MG5I.E86c0XHQG' WHERE email='admin@kampus.test';
UPDATE sc_users SET password='$2y$10$PR3x7IR3RnB7sfzIIfJ8k.fRwrkkpJKx2kF9zYTyoKx8AmAknHDxW' WHERE email='dosen@kampus.test';
UPDATE sc_users SET password='$2y$10$Wgqg36gFDH2YFv30qHCYSe4LZSkTSEWjmn0XnZTDni7j4EmEybXnO' WHERE email='mhs@kampus.test';
UPDATE shop_users SET password='$2y$10$cHcecCWc3P9AFspWuykjQeuWAelfYY1Recpfst5khZNgXHibuGN6y' WHERE email='admin@toko.test';
UPDATE shop_users SET password='$2y$10$n4iBEtled2cefwqGRCxKvOYOBdE4otIsKSDNJR8XVtOH4LfOHGY5m' WHERE email='pembeli@toko.test';
UPDATE shop_users SET password='$2y$10$2fHMSIBNXy8sBo5pOmglGOl4S28EZv5j0Y.ysHFvkqb6Sc8BmwxEu' WHERE email='budi@toko.test';
UPDATE shop_users SET password='$2y$10$4owXbne9P.PnyVG5sKVNn.JFpMeVVm62YJPbAauOnUpVl3Qi2nZDe' WHERE email='sari@toko.test';
UPDATE inv_users SET password='$2y$10$.1nJnlv6.iP10hnKOXuvgO9cTQPmLvGsdkUE7k5whXOBqtz.sxBdm' WHERE email='admin@gudang.test';
UPDATE inv_users SET password='$2y$10$ISqkPJdyp7wyBFlapd038eecieguVaLpXmmvd5F4vKSOQ9lJTsak.' WHERE email='staff@gudang.test';
UPDATE mon_users SET password='$2y$10$I94oN7bj7fFQIpTTH0scOOCXyrtbrkbIjETBgTkxhL.N.OaKyMoca' WHERE email='admin@monitor.test';
UPDATE mon_users SET password='$2y$10$9CuEZgYfaYpgzgsmk65Ol.zebDnoBojFg0svh576oADdXdDoASgaq' WHERE email='dosen@monitor.test';
