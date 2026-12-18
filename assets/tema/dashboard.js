// 1) Menandai menu sidebar yang sedang dibuka (kelas "active").
// 2) Penanda jumlah izin menunggu di menu Perizinan (pengurus). Data: window.IZIN_MENUNGGU
// 3) Lonceng notifikasi di bar atas (pengurus dan penghuni). Data: window.NOTIF
// 4) Tabel otomatis bisa digeser ke samping di layar kecil.
//    Kedua data diisi oleh route.php masing-masing.
(function () {
  function tandai() {
    var p = new URLSearchParams(location.search).get('page') || 'dashboard';
    var induk = {
      'tambah-pengumuman': 'pengumuman', 'edit-pengumuman': 'pengumuman', 'hapus-pengumuman': 'pengumuman',
      'tambah-penghuni': 'penghuni', 'edit-penghuni': 'penghuni', 'hapus-penghuni': 'penghuni',
      'ajukan-izin': 'perizinan', 'batal-izin': 'perizinan'
    };
    if (induk[p]) { p = induk[p]; }

    document.querySelectorAll('.sidebar-menu .nav-link').forEach(function (a) {
      var m = (a.getAttribute('href') || '').match(/[?&]page=([^&]+)/);
      if (m && m[1] === p) { a.classList.add('active'); }
    });
  }

  function penandaIzin() {
    var n = window.IZIN_MENUNGGU;
    if (typeof n !== 'number' || n <= 0) { return; }
    var link = document.querySelector('.sidebar-menu a[href*="page=perizinan"]');
    if (!link || link.querySelector('.penanda-izin')) { return; }
    var b = document.createElement('span');
    b.className = 'penanda-izin badge rounded-pill text-bg-warning';
    b.style.marginLeft = 'auto';
    b.textContent = n;
    link.appendChild(b);
  }

  function el(tag, kelas, teks) {
    var e = document.createElement(tag);
    if (kelas) { e.className = kelas; }
    if (teks !== undefined) { e.textContent = teks; }   // textContent: aman dari HTML/skrip
    return e;
  }

  function lonceng() {
    var d = window.NOTIF;
    if (!d || typeof d.total !== 'number') { return; }
    var ul = document.querySelector('.app-header .navbar-nav.ms-auto');
    if (!ul || ul.querySelector('.lonceng-notif')) { return; }

    var li = el('li', 'nav-item dropdown lonceng-notif');
    var a = el('a', 'nav-link');
    a.href = '#';
    a.setAttribute('data-bs-toggle', 'dropdown');
    a.setAttribute('aria-expanded', 'false');
    a.setAttribute('aria-label', 'Notifikasi');

    // kotak berisi lonceng dan angka
    var kotak = el('span');
    kotak.style.cssText = 'display:inline-flex;align-items:center;gap:.45rem;padding:.2rem .75rem;' +
                          'border:1px solid var(--bs-border-color);border-radius:10px;';
    var ik = el('i', 'bi bi-bell-fill');
    ik.style.color = '#f2b01e';
    kotak.appendChild(ik);
    if (d.total > 0) {
      var angka = el('span', '', d.total);
      angka.style.fontWeight = '600';
      kotak.appendChild(angka);
    }
    a.appendChild(kotak);
    li.appendChild(a);

    // isi dropdown
    var menu = el('ul', 'dropdown-menu dropdown-menu-end');
    menu.style.minWidth = '300px';
    var kepala = el('li');
    kepala.appendChild(el('h6', 'dropdown-header', 'Notifikasi'));
    menu.appendChild(kepala);

    var items = d.items || [];
    if (items.length === 0) {
      var kosong = el('li');
      kosong.appendChild(el('span', 'dropdown-item-text text-muted', 'Tidak ada notifikasi baru'));
      menu.appendChild(kosong);
    }
    items.forEach(function (it) {
      var r = el('li');
      var l = el('a', 'dropdown-item');
      l.href = it.href || '#';
      var t = el('div', 'fw-semibold text-truncate', it.teks);
      t.style.maxWidth = '270px';
      l.appendChild(t);
      if (it.info) { l.appendChild(el('small', 'text-muted', it.info)); }
      r.appendChild(l);
      menu.appendChild(r);
    });

    if (d.semua && d.total > 0) {
      var pemisah = el('li');
      pemisah.appendChild(el('hr', 'dropdown-divider'));
      menu.appendChild(pemisah);
      var akhir = el('li');
      var la = el('a', 'dropdown-item text-center', d.labelsemua || 'Lihat semua');
      la.href = d.semua;
      akhir.appendChild(la);
      menu.appendChild(akhir);
    }

    li.appendChild(menu);
    ul.insertBefore(li, ul.firstChild);
  }

  // Tabel dibungkus otomatis agar bisa digeser ke samping di layar kecil (tidak terpotong)
  function tabelResponsif() {
    document.querySelectorAll('.app-content table.table').forEach(function (t) {
      if (t.parentElement && t.parentElement.classList.contains('table-responsive')) { return; }
      var w = document.createElement('div');
      w.className = 'table-responsive';
      t.parentNode.insertBefore(w, t);
      w.appendChild(t);
      // lebar minimum menurut jumlah kolom, supaya isi kolom tidak terhimpit
      var kolom = t.querySelectorAll('tr:first-child > th').length;
      if (kolom > 0) { t.style.minWidth = Math.max(520, kolom * 120) + 'px'; }
    });
  }

  function mulai() { tandai(); penandaIzin(); lonceng(); tabelResponsif(); }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', mulai);
  } else {
    mulai();
  }
})();