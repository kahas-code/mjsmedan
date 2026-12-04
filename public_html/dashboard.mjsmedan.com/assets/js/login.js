// Tombol tampilkan/sembunyikan kata sandi. Tombol hanya muncul jika JavaScript aktif.
(function () {
  document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
    var input = document.getElementById(btn.getAttribute('data-toggle-password'));
    if (!input) { return; }
    btn.hidden = false;
    btn.addEventListener('click', function () {
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      var ic = btn.querySelector('i');
      if (ic) { ic.className = show ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye'; }
      btn.title = show ? 'Hide password' : 'Show password';
      btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
      btn.setAttribute('aria-pressed', show ? 'true' : 'false');
      input.focus();
    });
  });
})();
