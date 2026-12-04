import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';

/**
 * Toast global. Panggil dari mana saja:
 *   window.dispatchEvent(new CustomEvent('toast', { detail: { message: '...', type: 'success' } }))
 * atau di Alpine: $dispatch('toast', { message: '...', type: 'success' })
 * Tipe: success | info | warning | danger | violet. Opsional: action (label tombol kanan).
 */
Alpine.store('toasts', {
    items: [],
    push({ message, type = 'success', action = null, timeout = 4000 }) {
        const id = Date.now() + Math.random();
        this.items.push({ id, message, type, action });
        setTimeout(() => this.remove(id), timeout);
    },
    remove(id) {
        this.items = this.items.filter((t) => t.id !== id);
    },
});

window.addEventListener('toast', (e) => Alpine.store('toasts').push(e.detail ?? {}));

/**
 * Dialog konfirmasi global (lihat components/ui/confirm-dialog):
 *   if (await this.$store.confirm.ask({ title, message, confirmLabel: 'Hapus', tone: 'danger' })) { ... }
 */
Alpine.store('confirm', {
    open: false,
    title: '',
    message: '',
    confirmLabel: 'Ya, lanjutkan',
    tone: 'primary',
    resolver: null,
    ask({ title, message = '', confirmLabel = 'Ya, lanjutkan', tone = 'primary' }) {
        Object.assign(this, { title, message, confirmLabel, tone, open: true });
        return new Promise((resolve) => (this.resolver = resolve));
    },
    jawab(ya) {
        this.open = false;
        this.resolver?.(ya);
        this.resolver = null;
    },
});

/** Kelas badge per nilai, satu sumber untuk seluruh halaman (selaras dengan components/ui/badge). */
const TONE = {
    success: 'bg-success-soft text-success',
    warning: 'bg-warning-soft text-warning',
    danger: 'bg-danger-soft text-danger',
    info: 'bg-info-soft text-info',
    violet: 'bg-violet-soft text-violet',
    neutral: 'bg-neutral-soft text-neutral',
    yellow: 'bg-amber-100 text-amber-700',
};

Alpine.store('ref', {
    tone: TONE,
    peran: {
        'Admin Kurikulum': 'success',
        'Admin Kesiswaan': 'success',
        Admin: 'neutral',
        Guru: 'info',
        'Wali Kelas': 'violet',
        'Guru BK': 'warning',
        Siswa: 'neutral',
        'Orang Tua': 'yellow',
    },
    badge(tone) {
        return `inline-flex items-center whitespace-nowrap rounded-md px-2 py-0.5 text-xs font-semibold ${TONE[tone] ?? TONE.neutral}`;
    },
    peranBadge(peran) {
        return this.badge(this.peran[peran] ?? 'neutral');
    },
});

/** $angka(2010) â†’ "2.010" */
Alpine.magic('angka', () => (n) => Number(n ?? 0).toLocaleString('id-ID'));

/** $tanggal('2026-10-30') â†’ "30 Oktober 2026"; $tanggal(iso, true) â†’ "30 Okt 2026" */
Alpine.magic('tanggal', () => (iso, pendek = false) => {
    if (!iso) return '';
    const [y, m, d] = iso.split('-').map(Number);
    return new Date(y, m - 1, d).toLocaleDateString('id-ID', { day: 'numeric', month: pendek ? 'short' : 'long', year: 'numeric' }).replace('.', '');
});

window.Alpine = Alpine;
Alpine.plugin(focus);

// Dimulai setelah semua module script halaman dijalankan, supaya komponen
// Alpine.data() yang didaftarkan file JS halaman sudah tersedia.
document.addEventListener('DOMContentLoaded', () => Alpine.start());

// â”€â”€â”€ Topbar modul A3 (BK) (<x-topbar>); dijaga data-tb-bound agar tidak terikat dua kali dengan resources/js/topbar.js â”€â”€â”€
// Topbar (<x-topbar>): dropdown, pencarian, dan pintasan Ctrl/âŒ˜ + K.
document.addEventListener('DOMContentLoaded', () => {
    const bar = document.querySelector('[data-topbar]');
    if (!bar || bar.dataset.tbBound === '1') return;
    bar.dataset.tbBound = '1';

    /* ---------- Dropdown (tahun ajaran, notifikasi, profil) ---------- */
    const dropdowns = [...bar.querySelectorAll('[data-tb-dd]')];

    const setOpen = (dd, open) => {
        const btn = dd.querySelector('[data-tb-dd-toggle]');
        const menu = dd.querySelector('[data-tb-dd-menu]');
        if (!btn || !menu) return;
        menu.hidden = !open;
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    };
    const closeAll = (except) => dropdowns.forEach((dd) => dd !== except && setOpen(dd, false));

    dropdowns.forEach((dd) => {
        const toggleBtn = dd.querySelector('[data-tb-dd-toggle]');
        if (!toggleBtn) return;
        toggleBtn.addEventListener('click', () => {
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
            if (yearLabel) yearLabel.textContent = opt.dataset.tbYear;
            closeAll();
        });
    });

    /* ---------- Tandai semua notifikasi dibaca ---------- */
    const readAll = bar.querySelector('[data-tb-read-all]');
    if (readAll) {
        readAll.addEventListener('click', () => {
            bar.querySelectorAll('.tb-notif__item.is-new').forEach((n) => n.classList.remove('is-new'));
            bar.querySelector('[data-tb-dot]')?.remove();
            readAll.remove();
        });
    }

    /* ---------- Pencarian ---------- */
    const searchForm = bar.querySelector('[data-tb-search]');
    const searchInput = bar.querySelector('[data-tb-search-input]');
    const searchToggle = bar.querySelector('[data-tb-search-toggle]');
    const kbd = bar.querySelector('[data-tb-kbd]');

    const isMac = /Mac|iPhone|iPad/i.test(navigator.platform || navigator.userAgent);
    if (kbd && !isMac) kbd.textContent = 'Ctrl K';

    const openSearch = () => {
        if (searchForm) searchForm.classList.add('is-open');
        if (searchInput) {
            searchInput.focus();
            searchInput.select();
        }
    };

    searchToggle?.addEventListener('click', openSearch);
    searchInput?.addEventListener('blur', () => {
        if (!searchInput.value && searchForm) searchForm.classList.remove('is-open');
    });

    document.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            closeAll();
            openSearch();
        }
        if (e.key === 'Escape') {
            closeAll();
            if (searchInput && document.activeElement === searchInput) {
                searchInput.blur();
            }
        }
    });
});
