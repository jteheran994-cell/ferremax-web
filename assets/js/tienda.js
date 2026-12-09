document.addEventListener('DOMContentLoaded', function () {
  var t = document.querySelector('input[name="ref"][maxlength="19"]');
  if (t) {
    t.addEventListener('input', function () {
      var v = this.value.replace(/\D/g, '').slice(0, 16);
      this.value = v.replace(/(.{4})/g, '$1 ').trim();
    });
  }
  document.querySelectorAll('input[type="number"]').forEach(function (n) {
    n.addEventListener('change', function () {
      var mx = parseInt(n.getAttribute('max') || '9999', 10);
      if (parseInt(n.value, 10) > mx) { n.value = mx; }
      if (parseInt(n.value, 10) < 1 || isNaN(parseInt(n.value, 10))) { n.value = 1; }
    });
  });
  var ojo = document.getElementById('btnOjo');
  if (ojo) {
    ojo.addEventListener('click', function () {
      var c = document.getElementById('clave');
      if (!c) { return; }
      c.type = c.type === 'password' ? 'text' : 'password';
    });
  }
});