/* Opti Cloud 2.0 — progressive enhancements (the app works without JavaScript). */
(function () {
  'use strict';
  var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };

  // Clickable table rows
  $$('tr.rowlink').forEach(function (tr) {
    tr.addEventListener('click', function (e) {
      if (e.target.closest('a, button, form, input')) return;
      window.location = tr.getAttribute('data-href');
    });
  });

  // Confirmation before destructive actions
  $$('form[data-confirm]').forEach(function (f) {
    f.addEventListener('submit', function (e) { if (!window.confirm(f.getAttribute('data-confirm'))) e.preventDefault(); });
  });

  // Dismissible toasts
  $$('.toast').forEach(function (t) {
    var x = t.querySelector('.toast-x');
    if (x) x.addEventListener('click', function () { t.remove(); });
    if (!t.classList.contains('static') && t.classList.contains('toast-ok')) setTimeout(function () { t.style.transition = 'opacity .4s'; t.style.opacity = '0'; setTimeout(function () { t.remove(); }, 400); }, 4500);
  });

  // "/" focuses the global search
  document.addEventListener('keydown', function (e) {
    var tag = (e.target.tagName || '').toLowerCase();
    if (e.key === '/' && tag !== 'input' && tag !== 'textarea' && tag !== 'select') {
      var s = document.querySelector('[data-hotkey]');
      if (s) { e.preventDefault(); s.focus(); }
    }
  });

  // Mobile sidebar
  var toggle = document.querySelector('[data-toggle-sidebar]');
  if (toggle) toggle.addEventListener('click', function () { document.getElementById('sidebar').classList.toggle('open'); });

  // Select that navigates
  $$('select[data-nav]').forEach(function (s) { s.addEventListener('change', function () { window.location = s.value; }); });

  // Instant filter on tables
  var norm = function (s) { return s.toLowerCase().normalize ? s.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '') : s.toLowerCase(); };
  $$('input[data-filter]').forEach(function (input) {
    var table = document.querySelector(input.getAttribute('data-filter'));
    if (!table) return;
    var rows = $$('tbody tr', table);
    var texts = rows.map(function (r) { return norm(r.textContent); });
    input.addEventListener('input', function () {
      var terms = norm(input.value).trim().split(/\s+/);
      rows.forEach(function (r, i) {
        var ok = terms.every(function (t) { return texts[i].indexOf(t) !== -1; });
        r.classList.toggle('filtered-out', !ok);
      });
    });
  });

  // Sortable tables
  $$('table.sortable').forEach(function (table) {
    $$('thead th', table).forEach(function (th, col) {
      if (!th.textContent.trim()) return;
      th.addEventListener('click', function () {
        var dir = th.getAttribute('data-dir') === 'asc' ? 'desc' : 'asc';
        $$('thead th', table).forEach(function (o) { o.removeAttribute('data-dir'); });
        th.setAttribute('data-dir', dir);
        var type = th.getAttribute('data-type');
        var body = table.tBodies[0];
        var rows = $$('tr', body);
        var key = function (r) {
          var cell = r.cells[col];
          var v = cell.hasAttribute('data-sort') ? cell.getAttribute('data-sort') : cell.textContent.trim();
          if (type === 'num') return parseFloat(String(v).replace(/[^\d.,-]/g, '').replace(',', '.')) || 0;
          return type === 'date' ? v : norm(v);
        };
        rows.sort(function (a, b) {
          var x = key(a), y = key(b);
          var c = x < y ? -1 : (x > y ? 1 : 0);
          return dir === 'asc' ? c : -c;
        });
        rows.forEach(function (r) { body.appendChild(r); });
      });
    });
  });

  // Order form: prescriptions per patient and live totals
  var form = document.getElementById('order-form');
  if (form) {
    var rxMap = JSON.parse(form.getAttribute('data-rx') || '{}');
    var patient = form.querySelector('[data-patient]');
    var rxSel = form.querySelector('[data-rx-select]');
    var rxHint = form.querySelector('[data-rx-hint]');
    var mutHint = form.querySelector('[data-mutuelle-hint]');
    var od = form.querySelector('[data-lens="od"]');
    var og = form.querySelector('[data-lens="og"]');
    var same = form.querySelector('[data-same-lens]');
    var fmt = function (n) { return n.toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, ' ') + ' DH'; };
    var price = function (name) { var s = form.elements[name]; var o = s && s.options[s.selectedIndex]; return o ? parseFloat(o.getAttribute('data-price') || 0) : 0; };
    var amount = function (name) { return parseFloat(String(form.elements[name].value).replace(/\s/g, '').replace(',', '.')) || 0; };

    var fillRx = function (keep) {
      var list = rxMap[patient.value] || [];
      var current = keep ? rxSel.getAttribute('data-current') : (list[0] ? String(list[0].id) : '');
      rxSel.innerHTML = '<option value="">Sans ordonnance</option>';
      list.forEach(function (r) {
        var o = document.createElement('option');
        o.value = r.id; o.textContent = r.label;
        if (String(r.id) === String(current)) o.selected = true;
        rxSel.appendChild(o);
      });
      showRx();
      var po = patient.options[patient.selectedIndex];
      var mut = po ? po.getAttribute('data-mutuelle') : '';
      mutHint.textContent = mut ? 'Mutuelle du patient : ' + mut : (patient.value ? 'Patient sans mutuelle' : '');
    };
    var showRx = function () {
      var list = rxMap[patient.value] || [];
      var r = list.filter(function (x) { return String(x.id) === rxSel.value; })[0];
      rxHint.textContent = r ? 'OD ' + r.od + ' · OG ' + r.og + (r.add ? ' · addition : verres progressifs conseillés' : '') : '';
    };
    var update = function () {
      var frame = price('idmonture');
      var lenses = price('idverre_od') + price('idverre_og');
      var cl = price('idlentille') * (form.elements.idlentille.value ? (parseInt(form.elements.qte_lentille.value, 10) || 1) : 0);
      var remise = amount('remise'), mut = amount('part_mutuelle');
      var net = frame + lenses + cl - remise;
      var set = function (k, v) { form.querySelector('[data-sum="' + k + '"]').textContent = (k === 'remise' || k === 'mutuelle') && v > 0 ? '− ' + fmt(v) : fmt(v); };
      set('idmonture', frame); set('verres', lenses); set('idlentille', cl); set('remise', remise);
      set('net', net); set('mutuelle', mut); set('patient', net - mut);
      var fo = form.elements.idmonture.options[form.elements.idmonture.selectedIndex];
      form.querySelector('[data-out-warning]').hidden = !(fo && fo.getAttribute('data-out'));
    };
    patient.addEventListener('change', function () { fillRx(false); });
    rxSel.addEventListener('change', showRx);
    od.addEventListener('change', function () { if (same.checked) og.value = od.value; update(); });
    og.addEventListener('change', function () { if (og.value !== od.value) same.checked = false; });
    form.addEventListener('input', update);
    form.addEventListener('change', update);
    fillRx(true);
    update();
  }
})();
