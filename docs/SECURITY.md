# Catatan keamanan

## Yang sudah diterapkan
- Semua query memakai PDO prepared statement. Kolom urutan/filter tidak pernah disusun dari input mentah.
- Kata sandi: Argon2id, minimal 12 karakter. Sesi: cookie HttpOnly, Secure, SameSite=Lax; ID sesi diganti saat login; batas diam dan batas total sesi.
- Login dibatasi (5 per IP dan 10 per username per 15 menit). Reset kata sandi: token acak, hanya hash yang disimpan, berlaku 30 menit sekali pakai, dibatasi per IP dan per akun, tidak membocorkan apakah email terdaftar. Tautan reset memakai URL dari konfigurasi, bukan dari header Host.
- Semua aksi mengubah data memakai POST + token CSRF. Output HTML di-escape. Data JSON ke halaman memakai JSON_HEX_*.
- Unggahan gambar: validasi finfo + getimagesize, dikonversi ulang ke WebP (metadata dan muatan tersembunyi hilang), nama acak, folder unggahan memblokir eksekusi skrip. Hanya file `assets/uploads/products/{24 hex}.webp` yang bisa dihapus lewat dashboard.
- Form kontak (`send_mail.php`): hanya POST, honeypot, baris baru dibersihkan dari kolom satu baris (cegah injeksi header email), batas 5 kiriman per IP per jam, galat SMTP dicatat di log dan tidak ditampilkan ke pengunjung.
- Rahasia di luar web root; folder `app/` diblokir; header keamanan dan CSP ketat di dashboard; halaman error tidak menampilkan detail.

## Risiko yang tersisa dan tindakan
1. **Server asal dipanggil langsung tanpa Cloudflare.** `client_ip()` mempercayai header `CF-Connecting-IP`. Jika IP asli server diketahui, pembatas login bisa dikelabui. Tindakan: jangan bocorkan IP server (cek riwayat DNS), kuat-kan kata sandi admin, dan bila memungkinkan batasi akses port 80/443 ke rentang IP Cloudflare.
2. **Situs utama belum memakai CSP** (ada skrip inline dan CDN). Sebagai gantinya pasang header di `config-samples/htaccess-security-headers.txt.sample`.
3. **Satu admin, tanpa 2FA.** Gunakan kata sandi panjang unik dan email pemulihan yang diamankan 2FA. Pertimbangkan Cloudflare Access untuk dashboard.
4. **Reset kata sandi tidak mengeluarkan sesi lain.** Untuk satu admin risikonya kecil.
5. **Berkas diagnosa/alat** (`diag*.php`, `optimize-hero.php`, skrip admin awal, `send_mail.php` lama) tidak boleh tertinggal di server. Periksa File Manager.
6. **Cadangan.** Ekspor database dan unduh `assets/uploads/` secara berkala (cPanel Backup).
7. Aktifkan Cloudflare: SSL Full (strict), Always Use HTTPS, HSTS, Bot Fight Mode; aturan bypass cache untuk hostname dashboard.
