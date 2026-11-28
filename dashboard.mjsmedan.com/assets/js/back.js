// Tombol "Go Back": kembali ke halaman sebelumnya; jika tidak ada riwayat, menuju beranda dashboard.
(function () {
  document.querySelectorAll('[data-back]').forEach(function (el) {
    el.addEventListener('click', function (ev) {
      if (history.length > 1) { ev.preventDefault(); history.back(); }
    });
  });
})();
