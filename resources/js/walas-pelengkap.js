import Alpine from 'alpinejs';
import { api, toast } from './siakad-api';

// Pelengkap Rapor Wali Kelas — Figma wali kelas 3.01–3.03.
// Endpoint: GET/PUT /api/wali/pelengkap, /wali/periode, /wali/dkn (status kunci), /wali/paket (tanggal kunci).
const read = async path => (await api(path)).data;
const query = params => '?' + new URLSearchParams(params);
const BULAN = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
const jam = d => d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', timeZone: 'Asia/Jakarta' }).replace(':', '.');
const tanggal = (iso, denganJam = false) => {
    if (!iso) return '';
    const d = new Date(iso);
    return `${d.getDate()} ${BULAN[d.getMonth()]} ${d.getFullYear()}` + (denganJam ? `, ${jam(d)}` : '');
};
const MAKS_CATATAN = 300;
const JEDA_SIMPAN = 1500;

Alpine.data('walasPelengkap', (konteks) => ({
    konteks,
    maks: MAKS_CATATAN,
    periode: 'STS',
    periods: [],
    baris: [],
    a1Tersedia: false,
    terkunci: false,
    waktuKunci: null,
    filterStatus: 'semua',
    cari: '',
    aktif: null,          // id_riwayat_kelas textarea terakhir yang difokus (untuk templat)
    fokus: null,
    kotor: [],
    simpan: 'tersimpan',  // tersimpan | menyimpan | gagal | offline
    waktuSimpan: null,
    gagal: false,         // toast lokal "Gagal menyimpan catatan" + Coba lagi
    memuat: true,
    error: '',
    timer: null,

    async init() {
        window.addEventListener('offline', () => { this.simpan = 'offline'; });
        window.addEventListener('online', () => { if (this.simpan === 'offline') this.simpan = this.kotor.length ? 'gagal' : 'tersimpan'; });
        try {
            this.periods = await read('/wali/periode');
            await this.muat();
        } catch (e) {
            this.error = e.message;
            this.memuat = false;
        }
    },
    get idPeriode() { return this.periods.find(p => p.jenis === this.periode)?.id_periode; },
    get labelPeriode() { return this.periode === 'STS' ? 'STS' : 'Semester'; },
    async gantiPeriode(jenis) {
        if (this.periode === jenis) return;
        if (this.kotor.length) await this.jalankanSimpan();
        this.periode = jenis;
        await this.muat();
    },
    async muat() {
        if (!this.konteks.kelas || !this.idPeriode) { this.memuat = false; return; }
        this.memuat = true;
        this.error = '';
        this.baris = [];
        const params = { id_kelas: this.konteks.kelas.id_kelas, id_periode: this.idPeriode };
        try {
            const [data, dkn] = await Promise.all([read('/wali/pelengkap' + query(params)), read('/wali/dkn' + query(params))]);
            this.baris = data.siswa.map(s => ({
                id: s.id_riwayat_kelas, nis: s.siswa.nis, nama: s.siswa.nama,
                sakit: s.sakit, izin: s.izin, alpa: s.alpha, sumber: s.sumber_presensi, waktu: s.terakhir_disimpan,
                ekskul: s.ekskul, catatan: s.catatan_wali ?? '',
            }));
            // TODO: data dari backend — status rekap kehadiran resmi A1 per periode belum ada; dianggap tersedia bila ada data bersumber A1.
            this.a1Tersedia = data.status_presensi_a1 === 'tersedia' && this.baris.some(b => b.sumber === 'a1');
            // Terkunci bersama nilai: semua paket nilai kelas ini sudah dikunci Kurikulum.
            this.terkunci = !!dkn.semua_dikunci;
            this.waktuKunci = this.terkunci ? await this.cariWaktuKunci() : null;
            this.kotor = [];
            this.simpan = 'tersimpan';
            const terakhir = this.baris.map(b => b.waktu).filter(Boolean).sort().at(-1);
            this.waktuSimpan = terakhir ? jam(new Date(terakhir)) : null;
        } catch (e) {
            this.error = e.message;
        } finally {
            this.memuat = false;
        }
    },
    async cariWaktuKunci() {
        try {
            const paket = (await read('/wali/paket' + query({ id_periode: this.idPeriode })))
                .find(p => p.kelas?.id_kelas === this.konteks.kelas.id_kelas);
            if (!paket) return null;
            const detail = await read('/wali/paket/' + paket.id_paket_nilai);
            return detail.riwayat?.findLast(r => r.aksi === 'kunci')?.created_at ?? null;
        } catch {
            return null;
        }
    },

    // ---------- Ringkasan ----------
    lengkap(b) { return b.catatan.trim() !== ''; },
    get jumlahLengkap() { return this.baris.filter(b => this.lengkap(b)).length; },
    get jumlahBelum() { return this.baris.length - this.jumlahLengkap; },
    get persenCatatan() { return this.baris.length ? this.jumlahLengkap / this.baris.length * 100 : 0; },
    adaPredikat(b) { return b.ekskul.some(e => e.predikat); },
    get jumlahEkskul() { return this.baris.filter(b => this.adaPredikat(b)).length; },
    get waktuA1() {
        // Waktu paling awal: simpan catatan ikut memperbarui updated_at, jadi yang terawal paling dekat dengan waktu sinkron A1.
        const w = this.baris.filter(b => b.sumber === 'a1' && b.waktu).map(b => b.waktu).sort()[0];
        return w ? tanggal(w, true) : '';
    },
    get tanggalKunci() { return tanggal(this.waktuKunci); },

    // ---------- Tabel ----------
    get tampil() {
        const q = this.cari.trim().toLowerCase();
        return this.baris.filter(b => (this.filterStatus === 'semua' || (this.filterStatus === 'lengkap') === this.lengkap(b))
            && (!q || b.nama.toLowerCase().includes(q) || b.nis.includes(q)));
    },
    angkaHadir(v) { return this.a1Tersedia && v !== null && v !== undefined ? v : '—'; },
    tampilkanBelum() {
        this.filterStatus = 'belum';
        this.$nextTick(() => document.getElementById('pl-tabel')?.scrollIntoView({ behavior: 'smooth', block: 'start' }));
    },

    // ---------- Edit & simpan ----------
    ubah(b, teks) {
        if (this.terkunci) return;
        b.catatan = teks;
        if (!this.kotor.includes(b.id)) this.kotor.push(b.id);
        if (!navigator.onLine) { this.simpan = 'offline'; return; }
        this.simpan = 'menyimpan';
        clearTimeout(this.timer);
        this.timer = setTimeout(() => this.jalankanSimpan(), JEDA_SIMPAN);
    },
    sisipkan(teks) {
        if (this.terkunci) return;
        const b = this.baris.find(x => x.id === this.aktif) ?? this.baris.find(x => !this.lengkap(x));
        if (!b) return;
        const gabung = b.catatan.trim() ? `${b.catatan.trim()} ${teks}` : teks;
        this.ubah(b, gabung.slice(0, MAKS_CATATAN));
        this.$nextTick(() => document.querySelector(`[data-catatan="${b.id}"]`)?.focus());
    },
    async jalankanSimpan(semua = false) {
        clearTimeout(this.timer);
        const ids = semua ? this.baris.map(b => b.id) : [...this.kotor];
        if (!ids.length || this.terkunci) return true;
        if (!navigator.onLine) { this.simpan = 'offline'; return false; }
        this.simpan = 'menyimpan';
        const dikirim = Object.fromEntries(ids.map(id => [id, this.baris.find(b => b.id === id).catatan]));
        try {
            await api('/wali/pelengkap', 'PUT', {
                id_kelas: this.konteks.kelas.id_kelas,
                id_periode: this.idPeriode,
                items: ids.map(id => ({ id_riwayat_kelas: id, catatan_wali: dikirim[id].trim() || null })),
            });
            // Hanya tandai bersih bila teks belum berubah lagi sejak dikirim.
            this.kotor = this.kotor.filter(id => !(id in dikirim) || this.baris.find(b => b.id === id).catatan !== dikirim[id]);
            this.waktuSimpan = jam(new Date());
            this.simpan = this.kotor.length ? 'menyimpan' : 'tersimpan';
            this.gagal = false;
            if (this.kotor.length) this.timer = setTimeout(() => this.jalankanSimpan(), JEDA_SIMPAN);
            return true;
        } catch (e) {
            this.simpan = 'gagal';
            this.gagal = true;
            this.error = '';
            console.warn('Gagal menyimpan pelengkap rapor:', e.message);
            return false;
        }
    },
    async simpanSemua() {
        if (await this.jalankanSimpan(true)) toast(`Catatan wali tersimpan · ${this.waktuSimpan}`);
    },
    cobaLagi() {
        this.gagal = false;
        return this.jalankanSimpan();
    },
}));
