/* Toggle bahasa EN / ID untuk situs mjsmedan.com.
   Teks Inggris tetap ada di HTML (dibaca mesin pencari). Teks Indonesia dipasang oleh skrip ini.
   Kunci kamus = teks Inggris persis (spasi dirapikan). Teks yang tidak ada di kamus tetap Inggris. */
(function () {
  'use strict';

  /* ===== DATA BAHASA =====
     Untuk menambah bahasa: salin seluruh blok `id: { ... }` di bawah, ganti kuncinya (mis. `zh`),
     lalu terjemahkan isinya. Panduan lengkap: docs/BAHASA.md */
  var LANGS = {};
  LANGS.id = {};
  LANGS.id.dict = {
    /* Navigasi */
    'About Us': 'Tentang Kami', 'About US': 'Tentang Kami', 'Products': 'Produk', 'Market Range': 'Jangkauan Pasar',
    'Contact Us': 'Hubungi Kami', 'All products': 'Semua produk', 'All': 'Semua', 'Home': 'Beranda',
    'Download catalog (PDF)': 'Unduh katalog (PDF)', 'View catalog (PDF)': 'Lihat katalog (PDF)',
    'Translucent Soap': 'Sabun Transparan', 'Multipurpose Soap': 'Sabun Serbaguna',
    'Soap Bars': 'Sabun Batangan', 'Soap Noodles': 'Soap Noodles',
    'Translucent Soap Noodles': 'Soap Noodles Transparan', 'Translucent Soap Bars': 'Sabun Batangan Transparan',
    'Multipurpose Soap Noodles': 'Soap Noodles Serbaguna', 'Multipurpose Soap Bars': 'Sabun Batangan Serbaguna',
    'Soon': 'Segera', 'Toggle navigation': 'Buka/tutup navigasi', 'Previous': 'Sebelumnya', 'Next': 'Berikutnya',
    'Multitama Jaya Sentosa logo': 'Logo Multitama Jaya Sentosa', 'logo mjs': 'logo MJS',
    /* Hero */
    'Soap Noodles Manufacturer in Indonesia - PT Multitama Jaya Sentosa': 'Produsen Soap Noodles di Indonesia - PT Multitama Jaya Sentosa',
    'Soap noodles factory of PT Multitama Jaya Sentosa in Medan, Indonesia - view 1': 'Pabrik soap noodles PT Multitama Jaya Sentosa di Medan, Indonesia - tampilan 1',
    'Soap noodles factory of PT Multitama Jaya Sentosa in Medan, Indonesia - view 2': 'Pabrik soap noodles PT Multitama Jaya Sentosa di Medan, Indonesia - tampilan 2',
    'Soap noodles factory of PT Multitama Jaya Sentosa in Medan, Indonesia - view 3': 'Pabrik soap noodles PT Multitama Jaya Sentosa di Medan, Indonesia - tampilan 3',
    'Soap noodles factory of PT Multitama Jaya Sentosa in Medan, Indonesia - view 4': 'Pabrik soap noodles PT Multitama Jaya Sentosa di Medan, Indonesia - tampilan 4',
    /* About */
    'Play company video': 'Putar video perusahaan', 'Company video thumbnail': 'Gambar mini video perusahaan',
    'industry': 'industri', 'Vision': 'Visi', 'Mission': 'Misi',
    'We strive to be leading and trusted company for supply the soaps product to our local and worldwide customers.':
      'Kami berupaya untuk menjadi perusahaan terkemuka dan tepercaya dalam penyediaan produk sabun bagi pelanggan kami, baik di tingkat lokal maupun global.',
    'Provide the soaps products with best quality and competitive pricing for our customers and ensuring our customers to achieve their goals for growing their business as well':
      'Menyediakan produk sabun dengan kualitas terbaik dan harga yang kompetitif bagi para pelanggan, sekaligus memastikan mereka dapat mencapai tujuan dalam mengembangkan bisnisnya.',
    'Provide the soaps products with best quality and competitive pricing for our customers and ensuring our customers to achieve their goals for growing their business as well.':
      'Menyediakan produk sabun dengan kualitas terbaik dan harga yang kompetitif bagi para pelanggan, sekaligus memastikan mereka dapat mencapai tujuan dalam mengembangkan bisnisnya.',
    'Sustainability': 'Keberlanjutan', 'sustainability': 'keberlanjutan', 'Eco Solutions': 'Solusi Ramah Lingkungan',
    'eco solutions': 'solusi ramah lingkungan', 'Recycling Program': 'Program Daur Ulang', 'recycling program': 'program daur ulang',
    /* Products */
    'Download Product Catalog (PDF)': 'Unduh Katalog Produk (PDF)', 'View': 'Lihat',
    'See More': 'Lihat Selengkapnya', 'See Less': 'Lihat Lebih Sedikit',
    'Browse all soap noodles and soap bars': 'Telusuri semua soap noodles dan sabun batangan',
    'Products are not available yet': 'Produk belum tersedia',
    'This range is being prepared. Please contact us for the latest availability.': 'Lini produk ini sedang dipersiapkan. Silakan hubungi kami untuk ketersediaan terbaru.',
    'Contact us': 'Hubungi kami', 'Related products': 'Produk terkait', 'Request a quote': 'Minta penawaran',
    'Back to products': 'Kembali ke produk', 'Pages': 'Halaman',
    'Category': 'Kategori', 'Color': 'Warna', 'Packing': 'Kemasan', 'Loadability': 'Daya muat', 'Size': 'Ukuran',
    'Brown': 'Coklat', 'Dark Brown': 'Coklat tua', 'Green': 'Hijau', 'Pink': 'Merah muda', 'Red': 'Merah', 'Yellow': 'Kuning',
    'Off Yellow': 'Kuning gading', 'White': 'Putih', 'Snow White': 'Putih salju', 'Orange': 'Oranye',
    '25 kg PP Woven Bags': 'Karung anyaman PP 25 kg', 'In Brown Carton': 'Dalam karton coklat',
    '1.000 Bags = 25.00 MTs': '1.000 karung = 25,00 MT', 'Customized as required': 'Disesuaikan sesuai kebutuhan',
    /* Market */
    'We have a strong presence in various locations globally. Hover over or tap the map markers to see more details.':
      'Kami hadir kuat di berbagai lokasi di seluruh dunia. Arahkan kursor atau ketuk penanda peta untuk melihat detail lebih lanjut.',
    'Bata, Equatorial Guinea': 'Bata, Guinea Khatulistiwa', 'Malabo, Equatorial Guinea': 'Malabo, Guinea Khatulistiwa',
    'Pointe Noire, Republic of the Congo': 'Pointe Noire, Republik Kongo', 'Djibouti, Djibouti': 'Djibouti, Jibuti',
    'Zanzibar City, Tanzania': 'Kota Zanzibar, Tanzania',
    /* Contact */
    'Any question or remarks? Just write us a message!': 'Ada pertanyaan atau masukan? Tulis saja pesan kepada kami!',
    'Send a message': 'Kirim pesan', 'Our friendly team would love to hear from you.': 'Tim kami yang ramah senang mendengar dari Anda.',
    'First name': 'Nama depan', 'Last name': 'Nama belakang', 'Message': 'Pesan', 'you@company.com': 'anda@perusahaan.com',
    'Write your message...': 'Tulis pesan Anda...', 'Send message': 'Kirim pesan', 'Sending...': 'Mengirim...',
    'Please enter your first name.': 'Silakan isi nama depan Anda.',
    'Please enter a valid email address.': 'Silakan masukkan alamat email yang valid.',
    'Please write your message.': 'Silakan tulis pesan Anda.',
    'First name is required.': 'Nama depan wajib diisi.', 'Message is required.': 'Pesan wajib diisi.',
    'Message is too long (max 5000 characters).': 'Pesan terlalu panjang (maksimal 5000 karakter).',
    'Invalid request.': 'Permintaan tidak valid.',
    'Thank you! Your message has been sent successfully.': 'Terima kasih! Pesan Anda berhasil dikirim.',
    'Sorry, the message could not be sent. Please try again or contact us by WhatsApp or phone.': 'Maaf, pesan tidak dapat dikirim. Silakan coba lagi atau hubungi kami melalui WhatsApp atau telepon.',
    'There was an error sending your message. Please try again later.': 'Terjadi kesalahan saat mengirim pesan. Silakan coba lagi nanti.',
    'Email service is not configured yet.': 'Layanan email belum dikonfigurasi.',
    'Too many messages from your network. Please try again later or email us directly.': 'Terlalu banyak pesan dari jaringan Anda. Silakan coba lagi nanti atau kirim email langsung kepada kami.',
    /* Footer */
    'Address': 'Alamat', 'Phone': 'Telepon', 'Brochure': 'Brosur',
    'Download company brochure (PDF)': 'Unduh brosur perusahaan (PDF)', 'View company brochure (PDF)': 'Lihat brosur perusahaan (PDF)',
    'Open in Google Maps': 'Buka di Google Maps',
    'Market range map': 'Peta jangkauan pasar', 'World map of our market locations': 'Peta dunia lokasi pasar kami',
    'Map: © Alex Domaina,': 'Peta: © Alex Domaina,'
  };

  /* Paragraf dengan markup (HTML tepercaya, ditulis oleh pemilik situs) */
  LANGS.id.html = {
    about: 'PT MULTITAMA JAYA SENTOSA didirikan pada tahun 2023 dan berkantor pusat di Medan, Sumatera Utara, Indonesia. ' +
      'Kami merupakan produsen soap noodle (bahan baku sabun) dan sabun batangan di Indonesia. Tujuan utama kami adalah memenuhi ' +
      'permintaan pelanggan akan produk sabun baik berupa soap noodle maupun sabun batangan dengan menawarkan kualitas unggul pada harga ' +
      'yang kompetitif, sehingga produk kami tetap mampu bersaing di pasar global. Kami berkomitmen memberikan kepuasan melalui kualitas ' +
      'layanan, dengan tujuan membangun hubungan bisnis jangka panjang.'
  };
  LANGS.id.html.about = LANGS.id.html.about.replace('PT MULTITAMA JAYA SENTOSA', '<span class="fw-bold">PT MULTITAMA JAYA SENTOSA</span>');
  /* Label baris spesifikasi produk "Color : Brown" */
  LANGS.id.labels = { Color: 'Warna', Packing: 'Kemasan', Loadability: 'Daya muat', Size: 'Ukuran' };
  /* Judul tab (hanya beranda) dan baris hak cipta ({y} = tahun) */
  LANGS.id.title = 'Produsen Soap Noodles di Indonesia | Multitama Jaya Sentosa';
  LANGS.id.copy = '© {y} Multitama Jaya Sentosa. Hak cipta dilindungi.';
  /* Katalog PDF bahasa ini. Jika dihapus, tombol memakai katalog Inggris */
  LANGS.id.brochure = '/assets/files/mjs-brochure-id.pdf';
  LANGS.id.brochureName = 'MJS-Katalog-Produk-ID.pdf';

  var EN_BROCHURE = '/assets/files/mjs-brochure.pdf';
  var EN_BROCHURE_NAME = 'MJS-Product-Catalog-EN.pdf';
  var KEY = 'mjs-lang';
  var ATTRS = ['alt', 'placeholder', 'aria-label', 'title'];
  var lang = 'en';
  var originalText = new WeakMap();
  var originalAttr = new WeakMap();
  var originalHtml = new WeakMap();
  var originalTitle = document.title;

  function norm(s) { return s.replace(/\s+/g, ' ').trim(); }

  function translate(s) {
    var L = LANGS[lang];
    if (!L) { return null; }
    var D = L.dict;
    var n = norm(s);
    if (!n) { return null; }
    if (D.hasOwnProperty(n)) { return D[n]; }
    var m = n.match(/^(Color|Packing|Loadability|Size)\s*:\s*(.*)$/);
    if (m && L.labels) { var v = norm(m[2]); return L.labels[m[1]] + ' : ' + (D.hasOwnProperty(v) ? D[v] : v); }
    m = n.match(/^\u00a9\s*(\d{4}) Multitama Jaya Sentosa\. All rights reserved$/);
    if (m && L.copy) { return L.copy.replace('{y}', m[1]); }
    m = n.match(/^:\s*(.+)$/);                      /* teks setelah ikon, mis. ": Download company brochure (PDF)" */
    if (m && D.hasOwnProperty(m[1])) { return ': ' + D[m[1]]; }
    if (n.indexOf(' \u203a ') > -1) {
      var out = [];
      n.split(' \u203a ').forEach(function (p) { out.push(D.hasOwnProperty(p) ? D[p] : p); });
      return out.join(' \u203a ');
    }
    var sentences = n.replace(/([.!?])\s+/g, '$1\u0001').split('\u0001');
    if (sentences.length > 1) {
      var res = [], all = true;
      sentences.forEach(function (x) { if (D.hasOwnProperty(x)) { res.push(D[x]); } else { all = false; } });
      if (all) { return res.join(' '); }
    }
    return null;
  }

  function skip(el) {
    return !el || !el.closest || /^(SCRIPT|STYLE|NOSCRIPT|TEXTAREA|CODE|PRE)$/.test(el.tagName) || !!el.closest('[data-i18n-skip]');
  }

  function applyText(node) {
    var parent = node.parentNode;
    if (skip(parent) || (parent.closest && parent.closest('[data-i18n-html]'))) { return; }
    if (LANGS[lang]) {
      var base = originalText.has(node) ? originalText.get(node) : node.nodeValue;
      var t = translate(base);
      if (t !== null) {
        if (!originalText.has(node)) { originalText.set(node, base); }
        var lead = base.match(/^\s*/)[0], trail = base.match(/\s*$/)[0];
        node.nodeValue = lead + t + trail;
      }
    } else if (originalText.has(node)) {
      node.nodeValue = originalText.get(node);
      originalText.delete(node);
    }
  }

  function applyAttrs(el) {
    if (skip(el)) { return; }
    ATTRS.forEach(function (a) {
      if (!el.hasAttribute(a)) { return; }
      var store = originalAttr.get(el) || {};
      if (LANGS[lang]) {
        var base = a in store ? store[a] : el.getAttribute(a);
        var t = translate(base);
        if (t !== null) { store[a] = base; originalAttr.set(el, store); el.setAttribute(a, t); }
      } else if (a in store) {
        el.setAttribute(a, store[a]); delete store[a];
      }
    });
  }

  function applyHtml(el) {
    var key = el.getAttribute('data-i18n-html');
    var L = LANGS[lang];
    if (L && L.html && L.html[key]) {
      if (!originalHtml.has(el)) { originalHtml.set(el, el.innerHTML); }
      el.innerHTML = L.html[key];
    } else if (originalHtml.has(el)) {
      el.innerHTML = originalHtml.get(el);
      originalHtml.delete(el);
    }
  }

  function walk(root) {
    if (root.nodeType === 3) { applyText(root); return; }
    if (root.nodeType !== 1) { return; }
    if (root.hasAttribute && root.hasAttribute('data-i18n-html')) { applyHtml(root); }
    applyAttrs(root);
    root.querySelectorAll('[data-i18n-html]').forEach(applyHtml);
    root.querySelectorAll(ATTRS.map(function (a) { return '[' + a + ']'; }).join(',')).forEach(applyAttrs);
    var tw = document.createTreeWalker(root, NodeFilter.SHOW_TEXT);
    var nodes = [], n;
    while ((n = tw.nextNode())) { nodes.push(n); }
    nodes.forEach(applyText);
  }

  function setLinks() {
    document.querySelectorAll('a[data-brochure]').forEach(function (a) {
      var L = LANGS[lang];
      a.setAttribute('href', (L && L.brochure) || EN_BROCHURE);
      if (a.hasAttribute('download')) { a.setAttribute('download', (L && L.brochureName) || EN_BROCHURE_NAME); }
    });
  }

  function setLang(next, save) {
    lang = LANGS[next] ? next : 'en';
    document.documentElement.setAttribute('lang', lang);
    walk(document.body);
    setLinks();
    document.title = LANGS[lang] && LANGS[lang].title && document.body.hasAttribute('data-i18n-home') ? LANGS[lang].title : originalTitle;
    document.querySelectorAll('[data-lang]').forEach(function (b) {
      var on = b.getAttribute('data-lang') === lang;
      b.classList.toggle('active', on);
      b.setAttribute('aria-pressed', on ? 'true' : 'false');
    });
    if (save) { try { localStorage.setItem(KEY, lang); } catch (e) {} }
  }

  var observer = new MutationObserver(function (list) {
    if (!LANGS[lang]) { return; }
    list.forEach(function (m) {
      m.addedNodes.forEach(function (n) { walk(n); });
      if (m.type === 'childList' && m.target && m.addedNodes.length === 0) { return; }
    });
    setLinks();
  });

  function init() {
    var q = null, saved = null;
    try { q = new URLSearchParams(location.search).get('lang'); } catch (e) {}
    try { saved = localStorage.getItem(KEY); } catch (e) {}
    document.addEventListener('click', function (e) {
      var b = e.target.closest && e.target.closest('[data-lang]');
      if (b) { e.preventDefault(); setLang(b.getAttribute('data-lang'), true); }
    });
    observer.observe(document.body, { childList: true, subtree: true });
    var start = (q && (q === 'en' || LANGS[q])) ? q : saved;
    if (start && LANGS[start]) { setLang(start, q === start); } else { setLang('en', false); }
  }

  if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', init); } else { init(); }
})();
