// Pratinjau gambar yang baru dipilih sebelum disimpan.
(function () {
  var input = document.getElementById('f_images');
  var box = document.getElementById('newPreview');
  if (!input || !box) { return; }
  input.addEventListener('change', function () {
    box.textContent = '';
    Array.prototype.forEach.call(input.files, function (f) {
      if (!/^image\//.test(f.type)) { return; }
      var img = document.createElement('img');
      img.src = URL.createObjectURL(f);
      img.width = 96; img.height = 96; img.alt = '';
      img.style.objectFit = 'cover'; img.style.borderRadius = '6px';
      box.appendChild(img);
    });
  });
})();
