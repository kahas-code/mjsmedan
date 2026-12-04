# Website dan Dashboard PT Multitama Jaya Sentosa (mjsmedan.com)

PHP native + Bootstrap 5 + Leaflet + MariaDB di shared hosting Rumahweb (cPanel, PHP 8.4). Tanpa Node.js dan tanpa proses build.

| Bagian | Alamat | Fungsi |
|---|---|---|
| Situs publik | mjsmedan.com | Beranda, katalog (`/products`), detail produk (`/product/...`), `sitemap.xml`, form kontak (`/contact`) |
| Dashboard admin | dashboard.mjsmedan.com | Kelola produk: tambah/ubah/hapus, gambar otomatis WebP, urutan, status terbit, centang tampil di beranda, reset kata sandi lewat email |

## Struktur repositori
Isi `public_html/` sama persis dengan isi folder `public_html` di hosting.
```
public_html/
  index.php, site.php, send_mail.php, robots.txt
  app/                       kode bersama (diblokir dari web) - situs dan dashboard
    pages/ site_pages/ error-pages/
  assets/css/ assets/files/ assets/img/ assets/uploads/
  dashboard.mjsmedan.com/    document root subdomain dashboard (index.php + assets/js)
config-samples/              contoh .htaccess dan konfigurasi (isi rahasia TIDAK di sini)
database/                    schema.sql + migrations/
error-pages/                 halaman error cPanel (.shtml): site/ dan dashboard/
tools/                       alat sekali pakai (optimize-hero.php) - jangan dibiarkan di server
docs/                        DEPLOY.md, SECURITY.md
```

## Rahasia (tidak pernah masuk GitHub)
- `/home/mjsmed97/app-config.php` - database, URL, `migration_token`. Contoh: `config-samples/app-config.sample.php`
- `/home/mjsmed97/mail-config.php` - SMTP. Contoh: `config-samples/mail-config.sample.php`

Keduanya berada di luar `public_html`. `.gitignore` sudah mengecualikannya.

## Belum ada di repositori (tambahkan sendiri dari hosting)
- Foto dan ikon di `public_html/assets/img/` (logo, foto pabrik, dst.) dan `assets/css/styles2.css` milik Anda. Salin versi terbaru dari hosting sebelum commit pertama.
- `public_html/phpmailer/` (Exception.php, PHPMailer.php, SMTP.php) - unduh dari github.com/PHPMailer/PHPMailer.

Lihat `docs/DEPLOY.md` untuk cara memasang dan memperbarui, dan `docs/SECURITY.md` untuk catatan keamanan.
