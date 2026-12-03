-- Migration: Tambah kolom profil ke tabel users
-- Jalankan query ini di phpMyAdmin atau MySQL CLI

ALTER TABLE users
ADD COLUMN telepon VARCHAR(20) DEFAULT NULL AFTER role,
ADD COLUMN alamat TEXT DEFAULT NULL AFTER telepon,
ADD COLUMN tanggal_lahir DATE DEFAULT NULL AFTER alamat,
ADD COLUMN jenis_kelamin ENUM('Laki-laki','Perempuan') DEFAULT NULL AFTER tanggal_lahir,
ADD COLUMN no_ktp VARCHAR(20) DEFAULT NULL AFTER jenis_kelamin,
ADD COLUMN foto_ktp VARCHAR(255) DEFAULT NULL AFTER no_ktp,
ADD COLUMN no_sim VARCHAR(20) DEFAULT NULL AFTER foto_ktp,
ADD COLUMN foto_sim VARCHAR(255) DEFAULT NULL AFTER no_sim;
