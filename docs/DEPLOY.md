# Pemasangan dan pembaruan

## Pemasangan awal (urutan)
1. Buat database dan user MariaDB di cPanel. Impor `database/schema.sql` lewat phpMyAdmin.
2. Buat `/home/<akun>/app-config.php` dan `mail-config.php` dari file contoh. Awali file dengan `<?php`. Isi kata sandi hanya di server.
3. Unggah isi `public_html/` ke `public_html/` (jangan unggah `tools/` dan `database/`).
4. Subdomain dashboard: document root `public_html/dashboard.mjsmedan.com`. Tambahkan isi `config-samples/htaccess-dashboard-router.txt.sample` ke `.htaccess` subdomain itu.
5. `.htaccess` utama: tambahkan `htaccess-root.txt.sample` dan `htaccess-site-routing.txt.sample` ke `public_html/.htaccess` (jangan menimpa blok PHP/cPanel yang ada).
6. Halaman error cPanel: salin `error-pages/site/*.shtml` ke situs utama dan `error-pages/dashboard/*.shtml` ke subdomain dashboard (cPanel -> Error Pages).
7. Buat admin pertama lewat skrip pembuatan admin yang Anda pakai sebelumnya, lalu hapus skripnya.
8. Folder `assets/uploads/products/` harus bisa ditulis PHP (izin 755) dan berisi `.htaccess` pemblokir skrip.

## Setiap pembaruan
1. Cadangkan file yang akan ditimpa (cPanel -> File Manager -> Compress) dan, jika ada perubahan data, ekspor database.
2. Unggah file yang berubah. Jangan menimpa `.htaccess`, `app-config.php`, `mail-config.php`, dan isi `assets/uploads/`.
3. Uji di jendela penyamaran (Ctrl+F5): beranda, katalog, detail produk, form kontak, login dashboard, Console tanpa error merah.
4. Cloudflare -> Caching -> Purge Everything bila tampilan lama masih muncul.

## Cara mengembalikan
Ekstrak kembali cadangan. Migrasi database di `database/migrations/` hanya menambah, tidak menghapus.

## Alat optimasi gambar hero
`tools/optimize-hero.php` hanya dipakai sekali: unggah sementara ke `public_html/tools/`, jalankan dengan `?token=<migration_token>`, lalu HAPUS.


## Pembaruan otomatis lewat cPanel Git Version Control
Alur: ubah di laptop -> `git push` ke GitHub -> di cPanel tarik dan deploy.

Persiapan satu kali:
1. cPanel -> SSH Access -> Generate a New Key (nama bebas, mis. `github-deploy`) -> Manage -> **Authorize**. Salin *public key*.
2. GitHub -> repositori `mjsmedan` -> Settings -> Deploy keys -> Add deploy key -> tempel public key (tanpa centang write).
3. cPanel -> Git Version Control -> Create. Clone URL: `git@github.com:USERNAME/mjsmedan.git`. Repository Path: `/home/mjsmed97/repositories/mjsmedan` (di luar public_html). Branch: `main`.
4. Pastikan `.cpanel.yml` ada di akar repositori (sudah ada).
5. Cadangkan `public_html` (cPanel -> Backup / File Manager -> Compress) SEBELUM deploy pertama.

Setiap pembaruan:
1. Di laptop: `git add .`, `git status`, `git commit -m "..."`, `git push`.
2. cPanel -> Git Version Control -> Manage -> **Pull or Deploy** -> *Update from Remote*, lalu *Deploy HEAD Commit*.
3. Uji di jendela penyamaran (Ctrl+F5). Cloudflare Purge Cache bila perlu.

Catatan:
- Deploy hanya MENYALIN dan menimpa file yang ada di repositori. File yang dihapus dari repositori tidak otomatis terhapus di server.
- Salinan di cPanel harus bersih. Jangan mengedit file langsung di folder `repositories/mjsmedan`.
- File yang hanya ada di server (`.htaccess`, `phpmailer/`, `assets/uploads/`) tidak tersentuh.
- Untuk kembali ke versi lama: di laptop `git revert <commit>` lalu push dan deploy lagi.
