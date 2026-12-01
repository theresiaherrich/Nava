import Alpine from 'alpinejs';
import { api, toast } from './siakad-api';

// Rekap Nilai (DKN) Wali Kelas — Figma wali kelas 4.01–4.03. Endpoint: /api/wali/periode, /wali/dkn, /wali/paket, /wali/dkn/ekspor.
const read = async path => (await api(path)).data;
const query = params => '?' + new URLSearchParams(params);
const PER_HALAMAN = 10;
const BULAN = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

/** 88 → "88", 78.666 → "78,7", null → "—". */
export const angka = (n, digit = 1) => {
    if (n === null || n === undefined || Number.isNaN(Number(n))) return '—';
    const v = Number(n);
    return Number.isInteger(v) ? String(v) : v.toFixed(digit).replace('.', ',');
};
const tanggal = iso => {
    if (!iso) return '—';
    const d = new Date(iso);
    return `${d.getDate()} ${BULAN[d.getMonth()]}`;
};

Alpine.data('walasRekap', (konteks) => ({
    konteks,
    tab: 'siswa',
    periode: 'STS',
    periods: [],
    dkn: null,
    paket: [],
    cari: '',
    filterMapel: '',
    semuaKolom: false,
    halaman: 1,
    eksporBuka: false,
    memuat: true,
    sibuk: false,
    error: '',

    async init() {
        try {
            this.periods = await read('/wali/periode');
            await this.muat();
        } catch (e) {
            this.error = e.message;
            this.memuat = false;
        }
        this.$watch('cari', () => { this.halaman = 1; });
        this.$watch('filterMapel', () => { this.halaman = 1; });
    },
    get idPeriode() { return this.periods.find(p => p.jenis === (this.periode === 'STS' ? 'STS' : 'SAS'))?.id_periode; },
    async gantiPeriode(jenis) {
        if (this.periode === jenis) return;
        this.periode = jenis;
        await this.muat();
    },
    async muat() {
        if (!this.konteks.kelas || !this.idPeriode) { this.memuat = false; return; }
        this.memuat = true;
        this.error = '';
        try {
            const params = { id_kelas: this.konteks.kelas.id_kelas, id_periode: this.idPeriode };
            [this.dkn, this.paket] = await Promise.all([
                read('/wali/dkn' + query(params)),
                read('/wali/paket' + query({ id_periode: this.idPeriode })),
            ]);
        } catch (e) {
            this.error = e.message;
        } finally {
            this.memuat = false;
        }
    },

    // ---------- Kolom mapel ----------
    info(m) { return this.konteks.mapel[m.kode] ?? {}; },
    singkat(m) { return this.info(m).singkat ?? m.mapel; },
    get mapel() { return this.dkn?.mapel ?? []; },
    get kolom() {
        if (this.filterMapel) return this.mapel.filter(m => String(m.id_rombel) === this.filterMapel);
        return this.semuaKolom ? this.mapel : this.mapel.slice(0, this.konteks.kolom_dkn_tampil);
    },
    get adaSisaKolom() { return !this.filterMapel && this.mapel.length > this.konteks.kolom_dkn_tampil; },

    // ---------- Baris siswa ----------
    get siswa() {
        const q = this.cari.trim().toLowerCase();
        return (this.dkn?.siswa ?? []).filter(s => !q || s.siswa.nama.toLowerCase().includes(q) || (s.siswa.nisn ?? '').includes(q) || s.siswa.nis.includes(q));
    },
    get jumlahHalaman() { return Math.max(1, Math.ceil(this.siswa.length / PER_HALAMAN)); },
    get barisHalaman() { return this.siswa.slice((this.halaman - 1) * PER_HALAMAN, this.halaman * PER_HALAMAN); },
    get rentang() {
        if (!this.siswa.length) return '0 dari 0';
        const awal = (this.halaman - 1) * PER_HALAMAN + 1;
        return `${awal}–${Math.min(this.halaman * PER_HALAMAN, this.siswa.length)} dari ${this.siswa.length}`;
    },
    nilai(s, m) { return s.nilai[m.id_rombel] ?? null; },

    // ---------- Kartu statistik ----------
    get rataKelas() {
        const v = (this.dkn?.siswa ?? []).map(s => s.rata_rata).filter(x => x !== null);
        return v.length ? v.reduce((a, b) => a + b, 0) / v.length : null;
    },
    get kelengkapan() {
        const tot = this.mapel.reduce((a, m) => [a[0] + m.kelengkapan.sel_terisi, a[1] + m.kelengkapan.sel_wajib], [0, 0]);
        return tot[1] ? Math.round(tot[0] / tot[1] * 100) : 0;
    },

    // ---------- Tab kelengkapan per mapel ----------
    paketMapel(m) { return this.paket.find(p => p.mapel === m.mapel && p.kelas?.id_kelas === this.konteks.kelas.id_kelas); },
    get barisKelengkapan() {
        const urut = this.konteks.urutan_kelengkapan;
        const posisi = m => { const i = urut.indexOf(m.kode); return i < 0 ? 999 : i; };
        return [...this.mapel].sort((a, b) => posisi(a) - posisi(b) || a.mapel.localeCompare(b.mapel));
    },
    kelompok(m) { return (this.info(m).kelompok ?? '').replace('{rombel}', this.paketMapel(m)?.rombel ?? ''); },
    terisi(m) {
        const k = m.kelengkapan;
        const lengkap = k.jumlah_tp ? k.jumlah_siswa - k.siswa_belum_lengkap.length : 0;
        return { lengkap, total: k.jumlah_siswa, persen: k.jumlah_siswa ? lengkap / k.jumlah_siswa * 100 : 0 };
    },
    status(m) {
        const k = m.kelengkapan;
        switch (m.status_paket) {
            case 'terkirim': return ['Menunggu verifikasi', 'info'];
            case 'perlu_revisi': return ['Dikembalikan', 'violet'];
            case 'disetujui': return ['Disetujui', 'success'];
            case 'dikunci': return ['Terkunci', 'success'];
            default:
                if (!k.jumlah_tp) return ['Belum ada TP', 'danger'];
                return k.sel_terisi ? ['Sedang diisi', 'warning'] : ['Belum mulai', 'neutral'];
        }
    },
    rataMapel(m) {
        if (m.status_paket === 'draf') return null;
        const v = (this.dkn?.siswa ?? []).map(s => s.nilai[m.id_rombel]).filter(x => x !== null && x !== undefined);
        return v.length ? v.reduce((a, b) => a + b, 0) / v.length : null;
    },
    diperbarui(m) { return tanggal(this.paketMapel(m)?.waktu_kirim); },

    // ---------- Ekspor ----------
    async ekspor(format) {
        if (this.sibuk || !this.dkn) return;
        this.sibuk = true;
        this.eksporBuka = false;
        try {
            const params = { id_kelas: this.konteks.kelas.id_kelas, id_periode: this.idPeriode, format };
            const response = await api('/wali/dkn/ekspor' + query(params));
            const url = URL.createObjectURL(await response.blob());
            const link = Object.assign(document.createElement('a'), {
                href: url, download: `dkn-${this.periode.toLowerCase()}-${this.konteks.kelas.nama.toLowerCase()}.${format}`,
            });
            link.click();
            setTimeout(() => URL.revokeObjectURL(url), 1000);
            toast(`DKN ${this.konteks.kelas.nama} berhasil diekspor`, 'info');
        } catch (e) {
            toast(e.message, 'danger');
        } finally {
            this.sibuk = false;
        }
    },
    angka,
}));
