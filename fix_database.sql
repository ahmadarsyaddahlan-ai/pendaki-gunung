-- Jalankan query ini di phpMyAdmin InfinityFree untuk menambah kolom yang kurang

-- 1. Tambah kolom image_url ke tabel mountains (jika belum ada)
ALTER TABLE mountains ADD COLUMN IF NOT EXISTS image_url VARCHAR(255) DEFAULT NULL;

-- 2. Tambah kolom slug dan thumbnail_url ke tabel articles (jika tabel ada)
-- ALTER TABLE articles ADD COLUMN IF NOT EXISTS slug VARCHAR(255) DEFAULT NULL;
