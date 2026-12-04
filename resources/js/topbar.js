// Topbar (<x-topbar>): dropdown, pencarian, dan pintasan Ctrl/⌘ + K.
document.addEventListener('DOMContentLoaded', () => {
    const bar = document.querySelector('[data-topbar]');
    if (!bar || bar.dataset.tbBound === '1') return;
    bar.dataset.tbBound = '1';

    /* ---------- Dropdown (tahun ajaran, notifikasi, profil) ---------- */
    const dropdowns = [...bar.querySelectorAll('[data-tb-dd]')];

    const setOpen = (dd, open) => {
        const btn = dd.querySelector('[data-tb-dd-toggle]');
        const menu = dd.querySelector('[data-tb-dd-menu]');
        menu.hidden = !open;
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    };
    const closeAll = (except) => dropdowns.forEach((dd) => dd !== except && setOpen(dd, false));

    dropdowns.forEach((dd) => {
        dd.querySelector('[data-tb-dd-toggle]').addEventListener('click', () => {
            const open = dd.querySelector('[data-tb-dd-menu]').hidden;
            closeAll(dd);
            setOpen(dd, open);
        });
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('[data-tb-dd]')) closeAll();
    });

    /* ---------- Pilih tahun ajaran (dummy: hanya ganti label) ---------- */
    const yearLabel = bar.querySelector('[data-tb-year-label]');
    bar.querySelectorAll('[data-tb-year]').forEach((opt) => {
        opt.addEventListener('click', () => {
            bar.querySelectorAll('[data-tb-year]').forEach((o) => {
                o.classList.toggle('is-selected', o === opt);
                o.setAttribute('aria-selected', o === opt ? 'true' : 'false');
            });
            yearLabel.textContent = opt.dataset.tbYear;
            closeAll();
            // TODO (backend): kirim tahun ajaran terpilih ke server, lalu muat ulang data halaman
        });
    });

    /* ---------- Pencarian ---------- */
    const searchForm = bar.querySelector('[data-tb-search]');
    const searchInput = bar.querySelector('[data-tb-search-input]');
    const searchToggle = bar.querySelector('[data-tb-search-toggle]');
    const kbd = bar.querySelector('[data-tb-kbd]');

    const isMac = /Mac|iPhone|iPad/i.test(navigator.platform || navigator.userAgent);
    if (kbd && !isMac) kbd.textContent = 'Ctrl K';

    const openSearch = () => {
        searchForm.classList.add('is-open');
        searchInput.focus();
        searchInput.select();
    };

    searchToggle?.addEventListener('click', openSearch);
    searchInput.addEventListener('blur', () => {
        if (!searchInput.value) searchForm.classList.remove('is-open');
    });

    /* Mode "menu": siswa & orang tua hanya mencari menu di sidebar (tanpa request ke server). */
    if (searchForm.dataset.tbMode === 'menu') {
        const hasil = bar.querySelector('[data-tb-results]');
        const templateItem = bar.querySelector('[data-tb-result-tpl]');

        const daftarMenu = () => {
            const tautan = [...document.querySelectorAll('#app-sidebar a[href]')]
                .map((a) => ({
                    label: a.textContent.replace(/\s+/g, ' ').trim().replace(/^A\d\s*/, ''),
                    href: a.getAttribute('href'),
                }))
                .filter((m) => m.href && m.href !== '#' && m.label);
            return tautan.filter((m, i) => tautan.findIndex((x) => x.href === m.href) === i);
        };

        const tampilkanHasil = () => {
            const kata = searchInput.value.trim().toLowerCase();
            hasil.innerHTML = '';
            if (!kata) {
                hasil.hidden = true;
                return;
            }
            const cocok = daftarMenu().filter((m) => m.label.toLowerCase().includes(kata));
            if (!cocok.length) {
                hasil.innerHTML = '<li class="px-3 py-2 text-sm text-muted">Menu tidak ditemukan</li>';
            }
            cocok.forEach((m) => {
                const item = templateItem.content.firstElementChild.cloneNode(true);
                const tautan = item.querySelector('a');
                tautan.href = m.href;
                tautan.textContent = m.label;
                hasil.appendChild(item);
            });
            hasil.hidden = false;
        };

        searchInput.addEventListener('input', tampilkanHasil);
        searchInput.addEventListener('blur', () => setTimeout(() => { hasil.hidden = true; }, 150));
        searchForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const pertama = hasil.querySelector('a');
            if (pertama) window.location.href = pertama.getAttribute('href');
        });
    }

    document.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            closeAll();
            openSearch();
        }
        if (e.key === 'Escape') {
            closeAll();
            if (document.activeElement === searchInput) {
                searchInput.blur();
            }
        }
    });
});
