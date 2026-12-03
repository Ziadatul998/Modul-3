(function () {
  var kunci = ['panjang', 'kesegaran', 'cacat'], timer = null;
  var $ = function (id) { return document.getElementById(id); };

  function pratinjau() {
    var q = kunci.map(function (k) { return k + '=' + encodeURIComponent($('n_' + k).value); }).join('&');
    fetch('api.php?' + q)
      .then(function (r) { return r.json(); })
      .then(function (d) {
        if (d.ok) {
          $('p_harga').textContent = d.harga_teks + ' / kg';
          $('p_kat').innerHTML = '<span class="badge b-' + d.kategori.toLowerCase() + '">' + d.kategori + '</span>';
          $('p_info').textContent = d.aturan_aktif + ' aturan aktif · ' + d.ms + ' ms';
        } else {
          $('p_harga').textContent = '–';
          $('p_kat').textContent = '';
          $('p_info').textContent = '⚠️ ' + d.pesan;
        }
      })
      .catch(function () { $('p_info').textContent = 'Pratinjau tidak tersedia.'; });
  }

  function tunda() { clearTimeout(timer); timer = setTimeout(pratinjau, 150); }

  kunci.forEach(function (k) {
    var r = $('r_' + k), n = $('n_' + k);
    if (!r || !n) return;
    r.addEventListener('input', function () { n.value = r.value; tunda(); });
    n.addEventListener('input', function () {
      var v = parseFloat(String(n.value).replace(',', '.'));
      if (!isNaN(v)) { r.value = v; }
      tunda();
    });
  });

  if ($('n_panjang')) pratinjau();
})();