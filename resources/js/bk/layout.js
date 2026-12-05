// Scoped A3 layout interactions. No changes to A1, A2, or A4.
document.addEventListener('DOMContentLoaded', () => {
  const sidebar = document.getElementById('app-sidebar');
  const overlay = document.getElementById('sidebar-overlay');
  const menuToggle = document.querySelector('[data-a3-menu-toggle]');
  if (!sidebar) return;
  const setOpen = (open) => {
    sidebar.classList.toggle('is-open', open);
    if (overlay) overlay.hidden = !open;
    if (menuToggle) {
      menuToggle.setAttribute('aria-expanded', String(open));
      menuToggle.setAttribute('aria-label', open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
    }
    document.body.classList.toggle('a3-drawer-open', open);
  };
  menuToggle?.addEventListener('click', () => setOpen(!sidebar.classList.contains('is-open')));
  overlay?.addEventListener('click', () => setOpen(false));
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') setOpen(false);
  });
  window.matchMedia('(min-width: 769px)').addEventListener('change', (event) => { if(event.matches) setOpen(false); });
  const input = document.getElementById('a3-menu-search');
  const results = document.getElementById('a3-search-results');
  const links = [...sidebar.querySelectorAll('.sb-sub[href], .sb-brand[href]')];
  if (input && results) {
    input.addEventListener('input', () => {
      const term = input.value.trim().toLocaleLowerCase('id');
      results.replaceChildren();
      if (term.length < 2) { results.hidden = true; return; }
      const matches = links.filter((link) => link.textContent.trim().toLocaleLowerCase('id').includes(term)).slice(0, 7);
      matches.forEach((link) => {
        const a = document.createElement('a');
        a.href = link.href;
        a.textContent = link.textContent.trim().replace(/\s+/g, ' ');
        results.appendChild(a);
      });
      if (!matches.length) { const p = document.createElement('p'); p.textContent = 'Menu tidak ditemukan atau belum tersedia.'; results.appendChild(p); }
      results.hidden = false;
    });
    document.addEventListener('click', (event) => {
      if (!event.target.closest('.a3-search')) results.hidden = true;
    });
    input.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') { results.hidden = true; input.blur(); }
    });
  }

  // Toggle status soal RIASEC via fetch() tanpa reload halaman.
  document.querySelectorAll('[data-bk-toggle-form]').forEach((form) => {
    form.addEventListener('submit', async (event) => {
      event.preventDefault();
      const btn = form.querySelector('[data-bk-toggle-btn]');
      const knob = form.querySelector('[data-bk-toggle-knob]');
      const label = form.querySelector('[data-bk-toggle-label]');
      const row = form.closest('tr');
      if (!btn || btn.disabled) return;

      btn.disabled = true;
      btn.classList.add('opacity-60');
      try {
        const res = await fetch(form.action, {
          method: 'POST',
          headers: {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
          },
          body: new FormData(form),
        });
        if (!res.ok) throw new Error(`HTTP ${res.status}`);
        const data = await res.json();
        const aktif = Boolean(data.aktif);

        btn.setAttribute('aria-checked', aktif ? 'true' : 'false');
        btn.title = aktif ? 'Klik untuk menonaktifkan soal' : 'Klik untuk mengaktifkan soal';
        btn.classList.toggle('bg-emerald-500', aktif);
        btn.classList.toggle('bg-slate-300', !aktif);
        knob?.classList.toggle('translate-x-4', aktif);
        knob?.classList.toggle('translate-x-0', !aktif);
        if (label) {
          label.textContent = aktif ? 'Aktif' : 'Nonaktif';
          label.classList.toggle('text-emerald-700', aktif);
          label.classList.toggle('text-slate-500', !aktif);
        }
        if (row) row.dataset.bkSoalAktif = aktif ? '1' : '0';
      } catch {
        form.submit();
      } finally {
        btn.disabled = false;
        btn.classList.remove('opacity-60');
      }
    });
  });

  // Live filter tabel A3 di sisi browser tanpa reload halaman.
  document.querySelectorAll('[data-bk-table-search]').forEach((searchEl) => {
    const tableId = searchEl.dataset.bkTableSearch;
    const table = document.getElementById(tableId);
    const tbody = table?.querySelector('tbody');
    if (!tbody) return;

    const filterRows = () => {
      const q = searchEl.value.trim().toLocaleLowerCase('id');
      const rows = [...tbody.querySelectorAll('tr:not([data-bk-empty-row])')];
      let visible = 0;

      rows.forEach((row) => {
        const match = !q || row.textContent.toLocaleLowerCase('id').includes(q);
        row.hidden = !match;
        if (match) visible++;
      });

      let emptyRow = tbody.querySelector('[data-bk-empty-row]');
      if (visible === 0 && rows.length > 0) {
        if (!emptyRow) {
          emptyRow = document.createElement('tr');
          emptyRow.dataset.bkEmptyRow = '1';
          const td = document.createElement('td');
          td.colSpan = table.querySelectorAll('thead th').length || 6;
          td.className = 'px-4 py-8 text-center text-xs text-slate-400';
          td.textContent = 'Data tidak ditemukan untuk kata kunci tersebut.';
          emptyRow.appendChild(td);
          tbody.appendChild(emptyRow);
        }
        emptyRow.hidden = false;
      } else if (emptyRow) {
        emptyRow.hidden = true;
      }
    };

    searchEl.addEventListener('input', filterRows);
    if (searchEl.value.trim()) filterRows();
  });
});
