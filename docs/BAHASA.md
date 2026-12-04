# Menambah bahasa baru (toggle bahasa)

Toggle bahasa dijalankan oleh `public_html/assets/js/i18n.js` (skrip kecil buatan sendiri, bukan pustaka luar).
Teks Inggris tetap ada di HTML. Skrip mengganti teks sesuai kamus bahasa terpilih.
Teks yang tidak ada di kamus tetap Inggris, jadi kamus boleh diisi bertahap.

## Langkah menambah bahasa (contoh: Mandarin, kode `zh`)
1. Buka `public_html/assets/js/i18n.js`. Salin seluruh blok `LANGS.id` (dict, html, labels, title, copy, brochure, brochureName)
   dan tempel di bawahnya dengan nama `LANGS.zh`. Terjemahkan isi kanan setiap pasangan `'Teks Inggris': 'Terjemahan'`.
   Bagian kiri (teks Inggris) jangan diubah, harus persis sama dengan teks di halaman.
2. Katalog PDF bahasa itu: taruh di `public_html/assets/files/mjs-brochure-zh.pdf`, lalu isi
   `LANGS.zh.brochure` dan `LANGS.zh.brochureName`. Jika tidak ada, tombol memakai katalog Inggris.
3. Tambahkan tombolnya di dua tempat (navbar): `public_html/index.php` dan `public_html/app/site_layout.php`, di bawah tombol ID:
   `<button type="button" class="lang-btn" data-lang="zh" aria-pressed="false">ZH</button>`
   Tombol terakhir sebaiknya bergaya bulat di ujung kanan (CSS `.lang-btn:last-child` sudah mengurusnya).
4. Uji: buka `https://mjsmedan.com/?lang=zh`, lalu klik tombol EN/ID/ZH bergantian. Periksa Console tanpa error.
5. Commit dan deploy seperti biasa.

## Aturan penulisan kamus
- Satu pasangan = satu kalimat atau frasa utuh. Spasi dan baris baru di HTML diabaikan saat mencocokkan.
- Paragraf yang memuat tag (mis. teks tebal) dikelola lewat `data-i18n-html="nama"` di HTML dan `LANGS.xx.html.nama` di skrip.
- Label spesifikasi produk ("Color : Brown") memakai `labels` dan nilai umum dari `dict`.
- Nama produk dan isi kolom Description dari dashboard tidak diterjemahkan otomatis.
- Bahasa dengan arah tulis kanan-ke-kiri (Arab) butuh tambahan CSS `dir="rtl"`, belum disiapkan.
