(function () {
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  // ---- kalkulator: tombol Acak / Contoh, opsi kofaktor, ukuran matriks ----
  var form = $('form[data-sample]');
  if (form) {
    var sample = JSON.parse(form.getAttribute('data-sample'));
    var grid = $('#grid');
    var curN = function () { var r = $('input[name=n]:checked', form); return r ? parseInt(r.value, 10) : parseInt(grid.style.getPropertyValue('--n'), 10); };
    var fill = function (m) {
      $$('input[name^="a["]', form).forEach(function (el) {
        var ij = el.name.match(/a\[(\d)\]\[(\d)\]/);
        var v = m[ij[1]] && m[ij[1]][ij[2]];
        el.value = (v === undefined ? '' : v);
      });
    };
    $$('[data-act]', form).forEach(function (b) {
      b.addEventListener('click', function () {
        var n = curN(), m = [];
        if (b.getAttribute('data-act') === 'sample') { fill(Array.isArray(sample[n]) ? sample[n] : sample); return; }
        for (var i = 0; i < 3; i++) { m[i] = []; for (var j = 0; j < 3; j++) m[i][j] = Math.floor(Math.random() * 10) - 3; }
        fill(m);
      });
    });
    var method = $('#method', form), kof = $('#kofopts');
    if (method && kof) method.addEventListener('change', function () { kof.hidden = method.value !== 'kofaktor'; });
    $$('input[name=n]', form).forEach(function (r) {
      r.addEventListener('change', function () { grid.style.setProperty('--n', r.value); grid.className = 'mgrid n' + r.value; });
    });
  }
  var hasil = $('#hasil');
  if (hasil) hasil.scrollIntoView({ behavior: 'smooth', block: 'start' });

  // ---- materi: tab ----
  var tabs = $('#tabs');
  if (tabs) {
    var show = function (name) {
      $$('button', tabs).forEach(function (b) { b.classList.toggle('on', b.dataset.tab === name); });
      $$('.pane').forEach(function (p) { p.classList.toggle('on', p.dataset.pane === name); });
    };
    tabs.addEventListener('click', function (e) { var b = e.target.closest('button'); if (b) { show(b.dataset.tab); history.replaceState(null, '', '#' + b.dataset.tab); } });
    var h = location.hash.slice(1); if (h && $('[data-pane="' + h + '"]')) show(h);
  }

  // ---- materi: penjelajah minor & kofaktor ----
  var ex = $('[data-explorer]');
  if (ex) {
    var A = [[2, 1, 3], [0, -1, 4], [1, 2, 5]], tbl = $('#exm'), out = $('#exout'), sel = [0, 1];
    var minor = function (i, j) { return A.filter(function (_, r) { return r !== i; }).map(function (row) { return row.filter(function (_, c) { return c !== j; }); }); };
    var m2 = function (m) { return m[0][0] * m[1][1] - m[0][1] * m[1][0]; };
    var fmt = function (x) { return String(x).replace('-', '−'); };
    var draw = function () {
      var i = sel[0], j = sel[1];
      tbl.textContent = '';
      A.forEach(function (row, r) {
        var tr = document.createElement('tr');
        row.forEach(function (v, c) {
          var td = document.createElement('td'); td.textContent = fmt(v);
          if (r === i && c === j) td.className = 'sel'; else if (r === i || c === j) td.className = 'x';
          td.addEventListener('click', function () { sel = [r, c]; draw(); });
          tr.appendChild(td);
        });
        tbl.appendChild(tr);
      });
      var M = minor(i, j), mv = m2(M), sg = ((i + j) % 2) ? -1 : 1, id = (i + 1) + '' + (j + 1);
      out.textContent = '';
      [
        'Elemen a' + id + ' = ' + fmt(A[i][j]),
        'Coret baris ' + (i + 1) + ' dan kolom ' + (j + 1) + ' → sisa [' + fmt(M[0][0]) + ' ' + fmt(M[0][1]) + '; ' + fmt(M[1][0]) + ' ' + fmt(M[1][1]) + ']',
        'Minor M' + id + ' = (' + fmt(M[0][0]) + ')(' + fmt(M[1][1]) + ') − (' + fmt(M[0][1]) + ')(' + fmt(M[1][0]) + ') = ' + fmt(mv),
        'Tanda (−1)^(' + (i + 1) + '+' + (j + 1) + ') = ' + (sg > 0 ? '+' : '−'),
        'Kofaktor C' + id + ' = ' + fmt(sg * mv + 0)
      ].forEach(function (t, k, arr) {
        var d = document.createElement('div'); d.textContent = t; if (k === arr.length - 1) d.style.fontSize = '18px';
        out.appendChild(d);
      });
    };
    draw();
  }
})();
