-- Jalankan di phpMyAdmin (database mjsmed97_mjs) SEBELUM mengunggah kode baru. Pengguna aplikasi tidak punya hak ALTER, jadi pakai akun utama cPanel.
ALTER TABLE products ADD COLUMN show_home TINYINT(1) NOT NULL DEFAULT 0 AFTER status;

-- Agar beranda tidak berubah: tiga produk Published teratas ditandai awalnya.
UPDATE products SET show_home = 1
WHERE id IN (SELECT id FROM (SELECT id FROM products WHERE status = 'published' ORDER BY sort_order, id LIMIT 3) AS top3);
