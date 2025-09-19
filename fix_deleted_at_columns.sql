-- Fix untuk menambahkan kolom deleted_at ke tabel yang sudah ada
-- Jalankan file ini jika tabel news dan institutions sudah ada tapi tidak ada kolom deleted_at

USE lpptka_db;

-- Tambah kolom deleted_at ke tabel news
ALTER TABLE `news` ADD COLUMN `deleted_at` timestamp NULL DEFAULT NULL AFTER `updated_at`;

-- Tambah kolom deleted_at ke tabel institutions  
ALTER TABLE `institutions` ADD COLUMN `deleted_at` timestamp NULL DEFAULT NULL AFTER `updated_at`;

-- Verifikasi kolom sudah ditambahkan
DESCRIBE `news`;
DESCRIBE `institutions`;

-- Catatan: Setelah menjalankan script ini, soft delete akan berfungsi dengan baik
-- Data yang dihapus akan disimpan di kolom deleted_at dengan timestamp
-- Untuk memulihkan data yang dihapus, gunakan: UPDATE table SET deleted_at = NULL WHERE id = ? 