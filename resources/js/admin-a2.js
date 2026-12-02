import Alpine from 'alpinejs';
import { api, toast } from './siakad-api';

/*
 * JS halaman Administrator A2. Aksi memakai endpoint API yang sudah ada (/api/...);
 * setelah berhasil halaman dimuat ulang dan toast ditampilkan lagi (sessionStorage).
 */
const FLASH = 'ad-toast';
window.addEventListener('load', () => {
    const pesan = sessionStorage.getItem(FLASH);
    if (!pesan) return;
    sessionStorage.removeItem(FLASH);
    const { message, type } = JSON.parse(pesan);
    setTimeout(() => toast(message, type), 150);
});

export const read = async path => (await api(path)).data;
export function flash(message, type = 'success') { sessionStorage.setItem(FLASH, JSON.stringify({ message, type })); }

/** Unduh respons non-JSON (xlsx/pdf/zip) dari endpoint GET/POST. */
export async function unduh(path, method = 'GET', body, namaFile) {
    const response = await api(path, method, body);
    const url = URL.createObjectURL(await response.blob());
    const disposisi = response.headers.get('content-disposition') ?? '';
    const nama = namaFile ?? (/filename="?([^";]+)/.exec(disposisi)?.[1] || 'unduhan');
    Object.assign(document.createElement('a'), { href: url, download: nama }).click();
    setTimeout(() => URL.revokeObjectURL(url), 1500);
}

/** Komponen aksi generik: form + kirim ke API, tampilkan error, toast, muat ulang. */
Alpine.data('adAksi', (awal = {}) => ({
    form: structuredClone(awal),
    error: '',
    sibuk: false,
    buka(nama, isi = {}) {
        this.form = { ...structuredClone(awal), ...isi };
        this.error = '';
        this.$dispatch('open-modal', nama);
    },
    async kirim(path, method, body, pesan, { muatUlang = true, tipe = 'success', modal = null } = {}) {
        if (this.sibuk) return false;
        this.sibuk = true;
        this.error = '';
        try {
            const hasil = await api(path, method, body);
            const teks = pesan ?? hasil?.message ?? 'Berhasil disimpan.';
            if (muatUlang) {
                flash(teks, tipe);
                window.location.reload();
            } else {
                toast(teks, tipe);
                if (modal) this.$dispatch('close-modal', modal);
            }
            return hasil;
        } catch (e) {
            this.error = e.message;
            return false;
        } finally {
            this.sibuk = false;
        }
    },
}));

window.adminA2 = { read, flash, unduh, toast, api };

/* ---------- Operator · Kelola Akun & Peran (Figma 2.02/2.03) ---------- */
const sandiAcak = () => {
    const huruf = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz';
    const ambil = (s, n) => Array.from({ length: n }, () => s[crypto.getRandomValues(new Uint32Array(1))[0] % s.length]).join('');
    return ambil(huruf, 6) + ambil('23456789', 3) + ambil('!@#$%', 1) + ambil(huruf, 2);
};

Alpine.data('adAkun', (rolesPilih) => ({
    form: {},
    error: '',
    sibuk: false,
    sandiAwal: null,
    get galatUsername() { return /username/i.test(this.error) ? this.error : ''; },
    kosong() { return { id: null, nama: '', username: '', email: '', password: '', roles: [], nip: '', status: 'ASN', alasan: '' }; },
    init() { this.form = this.kosong(); },
    tambah() { this.form = this.kosong(); this.error = ''; this.sandiAwal = null; this.$dispatch('open-modal', 'akun'); },
    ubah(u) { this.form = { ...this.kosong(), ...u, email: u.email ?? '' }; this.error = ''; this.sandiAwal = null; this.$dispatch('open-modal', 'akun'); },
    buatSandi() { this.form.password = sandiAcak(); },
    async simpan() {
        if (this.sibuk) return;
        if (!this.form.nama.trim() || !this.form.username.trim()) { this.error = 'Nama lengkap dan username wajib diisi.'; return; }
        if (!this.form.roles.length) { this.error = 'Pilih minimal satu peran.'; return; }
        this.sibuk = true;
        this.error = '';
        try {
            const data = { nama: this.form.nama.trim(), username: this.form.username.trim(), email: this.form.email.trim() || null };
            if (this.form.id) {
                await api('/akun/' + this.form.id, 'PUT', data);
                // Peran otomatis (Wali Kelas) dipertahankan; yang lain sesuai pilihan.
                await api('/akun/' + this.form.id + '/peran', 'PUT', { roles: this.form.roles.filter(r => rolesPilih.includes(r)) });
                flash(`Akun ${data.nama} diperbarui`);
                window.location.reload();
                return;
            }
            let idGuru = null;
            if (this.form.roles.includes('GURU')) {
                // Cek username dulu agar profil guru tidak terlanjur dibuat bila akun gagal.
                const sama = await api('/akun?q=' + encodeURIComponent(data.username));
                if ((sama.data ?? []).some(u => (u.username ?? '').toLowerCase() === data.username.toLowerCase())) {
                    throw new Error('Username sudah dipakai');
                }
                const guru = await api('/master/guru', 'POST', { nama: data.nama, status_kepegawaian: this.form.status, nip: this.form.status === 'ASN' ? (this.form.nip.trim() || null) : null });
                idGuru = guru.data?.id_guru ?? null;
            }
            const hasil = await api('/akun', 'POST', { ...data, password: this.form.password || null, roles: this.form.roles.filter(r => rolesPilih.includes(r)), id_guru: idGuru });
            this.sandiAwal = { pesan: `Akun ${data.nama} berhasil dibuat.`, sandi: hasil.data?.password_awal ?? this.form.password };
        } catch (e) {
            this.error = e.message;
        } finally {
            this.sibuk = false;
        }
    },
    async reset(id, nama) {
        if (!await this.$store.confirm.ask({ title: `Reset kata sandi ${nama}?`, message: 'Sistem membuat kata sandi sementara; pengguna wajib menggantinya saat login.', confirmLabel: 'Reset' })) return;
        try {
            const hasil = await api('/akun/' + id + '/reset-password', 'POST');
            this.form = { ...this.kosong(), nama };
            this.sandiAwal = { pesan: `Kata sandi ${nama} direset.`, sandi: hasil.data?.password_sementara };
            this.$dispatch('open-modal', 'akun');
        } catch (e) { toast(e.message, 'danger'); }
    },
    async status(id, nama, sekarang) {
        if (sekarang === 'aktif') { this.form = { ...this.kosong(), id, nama }; this.error = ''; this.$dispatch('open-modal', 'status-akun'); return; }
        try { await api('/akun/' + id + '/status', 'PATCH', { status_akun: 'aktif' }); flash(`Akun ${nama} diaktifkan`); window.location.reload(); }
        catch (e) { toast(e.message, 'danger'); }
    },
    async nonaktifkan() {
        if (!this.form.alasan.trim()) { this.error = 'Alasan wajib diisi.'; return; }
        this.sibuk = true;
        try { await api('/akun/' + this.form.id + '/status', 'PATCH', { status_akun: 'nonaktif', alasan: this.form.alasan.trim() }); flash(`Akun ${this.form.nama} dinonaktifkan`, 'info'); window.location.reload(); }
        catch (e) { this.error = e.message; } finally { this.sibuk = false; }
    },
}));

/* ---------- Operator · Data Siswa (Figma 2.04/2.05) ---------- */
const csrf = () => document.querySelector('meta[name="csrf-token"]').content;
async function unggah(path, file) {
    const body = new FormData();
    body.append('file', file);
    const r = await fetch('/api' + path, { method: 'POST', credentials: 'same-origin', headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf() }, body });
    const hasil = await r.json().catch(() => ({}));
    if (!r.ok) throw new Error(Object.values(hasil.errors ?? {}).flat()[0] ?? hasil.message ?? `Unggah gagal (HTTP ${r.status}).`);
    return hasil;
}

Alpine.data('adSiswa', () => ({
    form: {}, error: '', sibuk: false,
    berkas: null, hasil: null, langkah: 1, pilihan: 'valid',
    kosong() { return { id: null, nis: '', nisn: '', nama: '', jenis_kelamin: '', id_agama: '', id_kelas: '' }; },
    init() { this.form = this.kosong(); },
    unduhFormat() { unduh('/master/siswa-impor/template', 'GET', undefined, 'format-impor-siswa.xlsx').catch(e => toast(e.message, 'danger')); },
    tambah() { this.form = this.kosong(); this.error = ''; this.$dispatch('open-modal', 'siswa'); },
    ubah(s) { this.form = { ...this.kosong(), ...s }; this.error = ''; this.$dispatch('open-modal', 'siswa'); },
    async simpan() {
        if (!this.form.nis.trim() || !this.form.nama.trim()) { this.error = 'NIS dan nama wajib diisi.'; return; }
        if (!this.form.id && !this.form.id_kelas) { this.error = 'Pilih kelas asal.'; return; }
        this.sibuk = true; this.error = '';
        const data = { nis: this.form.nis.trim(), nisn: this.form.nisn.trim() || null, nama: this.form.nama.trim(),
            jenis_kelamin: this.form.jenis_kelamin || null, id_agama: this.form.id_agama ? Number(this.form.id_agama) : null };
        try {
            if (this.form.id) {
                await api('/master/siswa/' + this.form.id, 'PUT', data);
                flash(`Data ${data.nama} diperbarui`);
            } else {
                const baru = await api('/master/siswa', 'POST', data);
                await api('/master/kelas/' + this.form.id_kelas + '/anggota', 'POST', { id_siswa: [baru.data.id_siswa] });
                flash(`${data.nama} ditambahkan`);
            }
            window.location.reload();
        } catch (e) { this.error = e.message; } finally { this.sibuk = false; }
    },
    get masalah() {
        return (this.hasil?.gagal ?? []).flatMap((g, i) => Object.entries(g.errors ?? {}).map(([kolom, pesan], j) => ({
            k: `${i}-${j}`, baris: g.baris, kolom: kolom.replace(/^\w/, c => c.toUpperCase()),
            nilai: kolom === 'nis' ? g.nis : (kolom === 'nama' ? g.nama : '—'), pesan: [].concat(pesan).join(', '),
        })));
    },
    async pilih(file) {
        if (!file) return;
        this.berkas = file; this.hasil = null; this.error = ''; this.sibuk = true; this.langkah = 1;
        try { this.hasil = (await unggah('/master/siswa-impor/pratinjau', file)).data; this.langkah = 2; this.pilihan = 'valid'; }
        catch (e) { this.error = e.message; } finally { this.sibuk = false; }
    },
    async simpanImpor() {
        if (!this.hasil?.token) return;
        this.sibuk = true; this.langkah = 3;
        try {
            const r = (await api('/master/siswa-impor/simpan', 'POST', { token: this.hasil.token })).data;
            const gagal = (r.gagal?.length ?? 0) + this.hasil.gagal.length;
            flash(gagal ? `Impor gagal — ${gagal} baris bermasalah` : `${r.dibuat} data siswa berhasil diimpor`, gagal ? 'danger' : 'success');
            window.location.reload();
        } catch (e) { this.error = e.message; this.langkah = 2; } finally { this.sibuk = false; }
    },
}));

/* ---------- Operator · Data Guru (Figma 2.06) ---------- */
Alpine.data('adGuru', () => ({
    form: {}, error: '', sibuk: false,
    kosong() { return { id: null, nama: '', nip: '', status_kepegawaian: 'ASN', jenis_kelamin: '' }; },
    init() { this.form = this.kosong(); },
    tambah() { this.form = this.kosong(); this.error = ''; this.$dispatch('open-modal', 'guru'); },
    ubah(g) { this.form = { ...this.kosong(), ...g }; this.error = ''; this.$dispatch('open-modal', 'guru'); },
    async simpan() {
        if (!this.form.nama.trim()) { this.error = 'Nama wajib diisi.'; return; }
        if (this.form.status_kepegawaian === 'ASN' && !this.form.nip.trim()) { this.error = 'NIP wajib diisi untuk guru ASN.'; return; }
        this.sibuk = true; this.error = '';
        const data = { nama: this.form.nama.trim(), status_kepegawaian: this.form.status_kepegawaian,
            nip: this.form.status_kepegawaian === 'ASN' ? this.form.nip.trim() : null, jenis_kelamin: this.form.jenis_kelamin || null };
        try {
            await api('/master/guru' + (this.form.id ? '/' + this.form.id : ''), this.form.id ? 'PUT' : 'POST', data);
            flash(this.form.id ? `Data ${data.nama} diperbarui` : `${data.nama} ditambahkan`);
            window.location.reload();
        } catch (e) { this.error = e.message; } finally { this.sibuk = false; }
    },
}));

/* ---------- Operator · Data Kelas & Anggota (Figma 2.07/2.08) ---------- */
export const inisial = nama => (nama ?? '').split(/\s+/).filter(Boolean).slice(0, 2).map(k => k[0]).join('').toUpperCase();

Alpine.data('adKelas', ({ tujuan, idTa, idSemester, kelas }) => ({
    tujuan, kelas, form: { id: null, nama: '', nis: '', id_kelas: '', alasan: '' }, baru: { tingkat: 'X', nama: '' },
    pilihSiswa: [], error: '', sibuk: false, inisial,
    pindahkan(s) { this.form = { ...s, id_kelas: '', alasan: '' }; this.error = ''; this.$dispatch('open-modal', 'pindah'); },
    async simpanPindah() {
        if (!this.form.id_kelas) { this.error = 'Pilih kelas tujuan.'; return; }
        if (!this.form.alasan.trim()) { this.error = 'Alasan wajib diisi.'; return; }
        this.sibuk = true; this.error = '';
        try {
            await api('/master/anggota-kelas/' + this.form.id + '/pindah', 'POST', { id_kelas: Number(this.form.id_kelas), alasan: this.form.alasan.trim() });
            const ke = this.tujuan.find(t => t.id === Number(this.form.id_kelas))?.nama ?? '';
            flash(`${this.form.nama} dipindahkan ke ${ke}`); window.location.reload();
        } catch (e) { this.error = e.message; } finally { this.sibuk = false; }
    },
    async tambahAnggota() {
        this.sibuk = true; this.error = '';
        try {
            await api('/master/kelas/' + this.kelas.id_kelas + '/anggota', 'POST', { id_semester: idSemester, id_siswa: this.pilihSiswa.map(Number) });
            flash(`${this.pilihSiswa.length} siswa ditambahkan ke ${this.kelas.nama}`); window.location.reload();
        } catch (e) { this.error = e.message; } finally { this.sibuk = false; }
    },
    async simpanKelas() {
        if (!this.baru.nama.trim()) { this.error = 'Nama kelas wajib diisi.'; return; }
        this.sibuk = true; this.error = '';
        try { await api('/master/kelas', 'POST', { id_tahun_ajaran: idTa, nama: this.baru.nama.trim(), tingkat: this.baru.tingkat }); flash(`Kelas ${this.baru.nama.trim()} ditambahkan`); window.location.reload(); }
        catch (e) { this.error = e.message; } finally { this.sibuk = false; }
    },
}));

/* ---------- Operator · Relasi Orang Tua – Anak (Figma 2.09/2.10) ---------- */
Alpine.data('adRelasi', () => ({
    cariOrtu: '', ortu: [], pilihOrtu: null, hubungan: 'Ayah', cariSiswa: '', siswa: [], anak: [],
    idUbah: null, ubahNama: '', error: '', sibuk: false,
    async muatOrtu() { this.pilihOrtu = null; this.ortu = this.cariOrtu.trim().length < 2 ? [] : await read('/master/orang-tua?per_page=8&q=' + encodeURIComponent(this.cariOrtu.trim())); },
    async muatSiswa() { this.siswa = this.cariSiswa.trim().length < 2 ? this.siswa.filter(s => this.anak.includes(s.id_siswa)) : await read('/master/siswa?per_page=10&q=' + encodeURIComponent(this.cariSiswa.trim())); },
    hubungkanSiswa(s) {
        this.siswa = [{ id_siswa: s.id, nama: s.nama, nis: s.nis, kelas: { nama: s.kelas } }]; this.anak = [s.id];
        this.cariSiswa = ''; this.error = ''; this.$dispatch('open-modal', 'hubungkan');
    },
    async simpan() {
        if (!this.pilihOrtu) { this.error = 'Pilih akun orang tua.'; return; }
        if (!this.anak.length) { this.error = 'Pilih minimal satu anak.'; return; }
        this.sibuk = true; this.error = '';
        try {
            for (const id of this.anak) await api('/master/siswa/' + id + '/orang-tua', 'POST', { id_orang_tua: this.pilihOrtu.id_orang_tua, hubungan: this.hubungan });
            flash(`${this.pilihOrtu.nama} terhubung ke ${this.anak.length} anak`); window.location.reload();
        } catch (e) { this.error = e.message; } finally { this.sibuk = false; }
    },
    ubah(o) { this.idUbah = o.id; this.ubahNama = o.nama; this.error = ''; this.$dispatch('open-modal', 'ortu-ubah'); },
    async simpanUbah() {
        if (!this.ubahNama.trim()) { this.error = 'Nama wajib diisi.'; return; }
        this.sibuk = true;
        try { await api('/master/orang-tua/' + this.idUbah, 'PUT', { nama: this.ubahNama.trim() }); flash('Data orang tua diperbarui'); window.location.reload(); }
        catch (e) { this.error = e.message; } finally { this.sibuk = false; }
    },
    async putuskan(idOrtu, nama, anak) {
        if (!await this.$store.confirm.ask({ title: `Putuskan relasi ${nama}?`, message: `Akun ini tidak lagi dapat melihat rapor ${anak.map(a => a.nama).join(', ')}.`, confirmLabel: 'Putuskan', tone: 'danger' })) return;
        try { for (const a of anak) await api('/master/siswa/' + a.id + '/orang-tua/' + idOrtu, 'DELETE'); flash(`Relasi ${nama} diputuskan`, 'info'); window.location.reload(); }
        catch (e) { toast(e.message, 'danger'); }
    },
}));

/* ---------- Kurikulum · Tahun Ajaran & Semester (Figma 3.02/3.03) ---------- */
Alpine.data('adTahunAjaran', saran => ({
    nama: saran, pilih: { id: null, label: '', nama: '' }, error: '', sibuk: false,
    tambah() { this.nama = saran; this.error = ''; this.$dispatch('open-modal', 'ta-baru'); },
    konfirmasi(s) { this.pilih = s; this.error = ''; this.$dispatch('open-modal', 'aktifkan'); },
    async simpan() {
        if (!/^\d{4}\/\d{4}$/.test(this.nama.trim())) { this.error = 'Format tahun ajaran harus TTTT/TTTT, misalnya ' + saran + '.'; return; }
        this.sibuk = true; this.error = '';
        try {
            await api('/kurikulum/tahun-ajaran', 'POST', { nama: this.nama.trim() });
            flash(`Tahun ajaran ${this.nama.trim()} ditambahkan`); window.location.reload();
        } catch (e) { this.error = e.message; } finally { this.sibuk = false; }
    },
    async aktifkan() {
        this.sibuk = true; this.error = '';
        try {
            await api(`/kurikulum/semester/${this.pilih.id}/aktifkan`, 'POST');
            flash(`Semester ${this.pilih.label} diaktifkan`); window.location.reload();
        } catch (e) { this.error = e.message; } finally { this.sibuk = false; }
    },
}));

/* ---------- Kurikulum · Mata Pelajaran (Figma 3.04/3.05) ---------- */
Alpine.data('adMapel', fase => ({
    form: {}, error: '', sibuk: false,
    kosong() { return { id: null, kode: '', nama: '', fase, kelompok: 'Wajib', aktif: true }; },
    init() { this.form = this.kosong(); },
    tambah() { this.form = this.kosong(); this.error = ''; this.$dispatch('open-modal', 'mapel'); },
    ubah(m) { this.form = { ...this.kosong(), ...m }; this.error = ''; this.$dispatch('open-modal', 'mapel'); },
    async simpan() {
        if (!this.form.kode.trim() || !this.form.nama.trim()) { this.error = 'Kode dan nama wajib diisi.'; return; }
        this.sibuk = true; this.error = '';
        const data = { kode: this.form.kode.trim(), nama: this.form.nama.trim(), kelompok: this.form.kelompok, aktif: this.form.aktif };
        try {
            await api('/kurikulum/mapel' + (this.form.id ? '/' + this.form.id : ''), this.form.id ? 'PUT' : 'POST', data);
            flash(this.form.id ? `${data.nama} diperbarui` : `${data.nama} ditambahkan`); window.location.reload();
        } catch (e) { this.error = e.message; } finally { this.sibuk = false; }
    },
}));

/* ---------- Kurikulum · Rombel & Pembagian Mengajar (Figma 3.06–3.08) ---------- */
const WARNA_AVATAR = ['#2563eb', '#7c3aed', '#0e9f6e', '#d97706', '#db2777', '#0891b2'];

Alpine.data('adRombel', ({ guru, idSemester, kelas, beban }) => ({
    guru, kelas, beban, buka: null, cariGuru: '', error: '', sibuk: false, inisial,
    baru: { id_mapel: '', nama: '', campuran: false, kelas: [], id_guru: '' },
    warna: id => WARNA_AVATAR[id % 6],
    namaKelas(id) { return this.kelas.find(k => k.id_kelas === id)?.nama ?? ''; },
    pilihGuru(r) { this.cariGuru = ''; this.buka = this.buka?.id === r.id ? null : r; },
    kandidat() {
        const q = this.cariGuru.trim().toLowerCase();
        const cocok = this.guru.filter(g => !q || g.nama.toLowerCase().includes(q));
        // Guru yang sudah mengampu mapel yang sama tampil paling atas.
        return cocok.sort((a, b) => (b.mapel.includes(this.buka.id_mapel) - a.mapel.includes(this.buka.id_mapel)) || a.rombel - b.rombel).slice(0, 30);
    },
    async simpanGuru(g) {
        this.sibuk = true;
        try {
            await api(`/kurikulum/rombel/${this.buka.id}/guru`, 'PUT', { id_guru: [g.id] });
            flash(`Pengampu ${this.buka.nama} disimpan`); window.location.reload();
        } catch (e) { toast(e.message, 'error'); } finally { this.sibuk = false; }
    },
    buat() { this.baru = { id_mapel: '', nama: '', campuran: false, kelas: [], id_guru: '' }; this.error = ''; this.$dispatch('open-modal', 'rombel-baru'); },
    tambahKelas(e) {
        const id = Number(e.target.value); e.target.value = '';
        if (!id) return;
        this.baru.kelas = this.baru.campuran ? [...this.baru.kelas, id] : [id];
    },
    async simpanRombel() {
        const b = this.baru;
        if (!b.id_mapel || !b.nama.trim()) { this.error = 'Mata pelajaran dan nama rombel wajib diisi.'; return; }
        if (!b.kelas.length) { this.error = 'Pilih minimal satu kelas asal peserta.'; return; }
        if (b.campuran && b.kelas.length < 2) { this.error = 'Rombel campuran berisi siswa dari minimal dua kelas asal.'; return; }
        this.sibuk = true; this.error = '';
        try {
            const r = (await api('/kurikulum/rombel', 'POST', { id_semester: idSemester, id_mapel: Number(b.id_mapel), nama: b.nama.trim(),
                id_guru: b.id_guru ? [Number(b.id_guru)] : [] })).data;
            if (!b.campuran) {
                // Rombel reguler: seluruh siswa kelas asal menjadi peserta.
                await api(`/kurikulum/rombel/${r.id_rombel}/peserta`, 'POST', { id_kelas: b.kelas });
                flash(`Rombel ${b.nama.trim()} dibuat`); window.location.reload(); return;
            }
            // Rombel campuran: lanjut memilih peserta dari kelas asal di halaman detail.
            flash(`Rombel ${b.nama.trim()} dibuat — pilih pesertanya`);
            window.location.href = `/kurikulum/rombel/${r.id_rombel}?asal=${b.kelas.join(',')}`;
        } catch (e) { this.error = e.message; } finally { this.sibuk = false; }
    },
}));

/* ---------- Kurikulum · Detail Rombel (Figma 3.09/3.10) ---------- */
Alpine.data('adRombelDetail', ({ id, nama, calon, asal, guru, beban, pengampu }) => ({
    calon, asal, guru, beban, pengampu, pilih: [], kelasCalon: 0, cariCalon: '', hapusPeserta: {}, bukaGuru: false, cariGuru: '',
    error: '', sibuk: false, inisial,
    namaKelas(k) { return this.asal.find(a => a.id === k)?.nama ?? ''; },
    daftarCalon() {
        const q = this.cariCalon.trim().toLowerCase();
        return this.calon.filter(c => (!this.kelasCalon || c.kelas === this.kelasCalon) && (!q || c.nama.toLowerCase().includes(q) || String(c.nis).includes(q)));
    },
    kandidat() {
        const q = this.cariGuru.trim().toLowerCase();
        return this.guru.filter(g => !q || g.nama.toLowerCase().includes(q))
            .sort((a, b) => (this.pengampu.includes(b.id) - this.pengampu.includes(a.id)) || a.rombel - b.rombel).slice(0, 30);
    },
    tambah() { this.pilih = []; this.error = ''; this.$dispatch('open-modal', 'tambah-peserta'); },
    async simpan() {
        this.sibuk = true; this.error = '';
        try {
            const res = (await api(`/kurikulum/rombel/${id}/peserta`, 'POST', { id_riwayat_kelas: this.pilih })).data ?? {};
            const gagal = res.gagal?.length ?? 0;
            flash(`${res.ditambahkan ?? this.pilih.length} siswa ditambahkan ke ${nama}` + (gagal ? ` · ${gagal} gagal` : ''));
            window.location.reload();
        } catch (e) { this.error = e.message; } finally { this.sibuk = false; }
    },
    hapus(p) { this.hapusPeserta = p; this.error = ''; this.$dispatch('open-modal', 'hapus-peserta'); },
    async konfirmasiHapus() {
        this.sibuk = true; this.error = '';
        try {
            await api(`/kurikulum/rombel/${id}/peserta/${this.hapusPeserta.id}`, 'DELETE');
            flash(`${this.hapusPeserta.nama} dikeluarkan dari ${nama}`); window.location.reload();
        } catch (e) { this.error = e.message; } finally { this.sibuk = false; }
    },
    async simpanGuru(g) {
        this.sibuk = true;
        try {
            await api(`/kurikulum/rombel/${id}/guru`, 'PUT', { id_guru: [g.id] });
            flash(`Pengampu ${nama} disimpan`); window.location.reload();
        } catch (e) { toast(e.message, 'error'); } finally { this.sibuk = false; }
    },
}));

/* ---------- Kurikulum · Penetapan Wali Kelas (Figma 3.11) ---------- */
Alpine.data('adWaliKelas', ({ baris, guru, waliDi, idSemester }) => ({
    baris: baris.map(b => ({ ...b, awal: b.guru })), guru, waliDi, sibuk: false,
    diubah: b => (b.guru || null) !== (b.awal || null),
    perubahan() { return this.baris.filter(b => this.diubah(b)); },
    // Guru dipakai bila sedang dipilih di baris lain, atau menjadi wali kelas di tingkat lain (tidak tampil di tabel ini).
    kelasLain(id, b) {
        const lain = this.baris.find(x => x !== b && x.guru === id);
        if (lain) return lain.nama;
        const asal = this.waliDi[id];
        return asal && !this.baris.some(x => x.nama === asal) ? asal : null;
    },
    dipakai(id, b) { return !!this.kelasLain(id, b); },
    label(g, b) { const k = this.kelasLain(g.id, b); return k ? `${g.nama} · wali ${k}` : g.nama; },
    batal() { this.baris.forEach(b => { b.guru = b.awal; }); },
    async simpan() {
        const ubah = this.perubahan().filter(b => b.guru);
        this.sibuk = true;
        try {
            for (const b of ubah) await api(`/kurikulum/kelas/${b.id}/wali`, 'PUT', { id_guru: b.guru, id_semester: idSemester });
            flash(`${ubah.length} wali kelas disimpan · ${ubah.map(b => b.nama).join(', ')}`); window.location.reload();
        } catch (e) { toast(e.message, 'error'); } finally { this.sibuk = false; }
    },
}));

/* ---------- Kurikulum · Periode & Penguncian (Figma 3.12) ---------- */
Alpine.data('adPeriode', ({ idPeriode, jenis, semLabel, paketKunci }) => ({
    paketKunci, jadwal: { id: null, label: '', buka: '', tutup: '', alasan: '' }, daftarKunci: [], semua: false,
    kelasKoreksi: {}, mapelKoreksi: [], alasanKoreksi: '', batasKoreksi: '', errAlasan: false, error: '', sibuk: false,
    ubahJadwal(j) { this.jadwal = { ...j, alasan: '' }; this.error = ''; this.$dispatch('open-modal', 'jadwal'); },
    async simpanJadwal() {
        const j = this.jadwal;
        if (!j.buka || !j.tutup) { this.error = 'Tanggal buka dan tutup wajib diisi.'; return; }
        if (j.tutup < j.buka) { this.error = 'Tanggal tutup tidak boleh sebelum tanggal buka.'; return; }
        this.sibuk = true; this.error = '';
        try {
            await api(`/kurikulum/periode/${j.id}`, 'PUT', { tgl_buka: `${j.buka}T00:00:00+07:00`, tgl_tutup: `${j.tutup}T23:59:00+07:00` });
            flash(`Jadwal ${j.label} disimpan`); window.location.reload();
        } catch (e) { this.error = e.message; } finally { this.sibuk = false; }
    },
    kunci(kelas, semua = false) { this.daftarKunci = kelas; this.semua = semua; this.error = ''; this.$dispatch('open-modal', 'kunci'); },
    async simpanKunci() {
        this.sibuk = true; this.error = '';
        try {
            if (this.semua) await api(`/kurikulum/periode/${idPeriode}/kunci-semua-siap`, 'POST');
            else for (const k of this.daftarKunci) await api(`/kurikulum/periode/${idPeriode}/kelas/${k.id}/kunci`, 'POST');
            flash(`Nilai ${this.daftarKunci.map(k => k.nama).join(', ')} berhasil dikunci`); window.location.reload();
        } catch (e) { this.error = e.message; } finally { this.sibuk = false; }
    },
    koreksi(k) {
        this.kelasKoreksi = k; this.mapelKoreksi = []; this.alasanKoreksi = ''; this.batasKoreksi = ''; this.errAlasan = false; this.error = '';
        this.$dispatch('open-modal', 'koreksi');
    },
    tambahMapel(e) {
        const p = (this.paketKunci[this.kelasKoreksi.id] ?? []).find(x => x.id === Number(e.target.value));
        e.target.value = '';
        if (p) this.mapelKoreksi.push(p);
    },
    async simpanKoreksi() {
        this.errAlasan = !this.alasanKoreksi.trim();
        if (!this.mapelKoreksi.length) { this.error = 'Pilih minimal satu mata pelajaran yang dikoreksi.'; return; }
        if (this.errAlasan) { this.error = ''; return; }
        if (this.alasanKoreksi.trim().length < 5) { this.error = 'Alasan koreksi minimal 5 karakter.'; return; }
        this.sibuk = true; this.error = '';
        try {
            for (const p of this.mapelKoreksi) await api(`/kurikulum/paket/${p.id}/buka-koreksi`, 'POST', { catatan: this.alasanKoreksi.trim() });
            flash(`Koreksi ${this.mapelKoreksi.map(p => p.mapel).join(', ')} ${this.kelasKoreksi.nama} dibuka`); window.location.reload();
        } catch (e) { this.error = e.message; } finally { this.sibuk = false; }
    },
}));

/* ---------- Kurikulum · KKTP & Deskripsi Capaian (Figma 3.16) ---------- */
const TOKEN_KUAT = '[TP Tertinggi]';
const TOKEN_LEMAH = '[TP di Bawah KKTP]';
const esc = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

Alpine.data('adKktp', ({ tp, contoh, templat, kktpDefault, idMapel, mapel, tersimpan }) => ({
    tp: tp.map(t => ({ ...t, kktpAwal: t.kktp ?? kktpDefault, kktpBaru: t.kktp ?? kktpDefault })),
    contoh, kktpDefault, tersimpan, idx: 0, fokus: 'kuat', error: '', sibuk: false, inisial,
    kuatAwal: templat.kuat.replace(':tp', TOKEN_KUAT), lemahAwal: templat.penguatan.replace(':tp', TOKEN_LEMAH),
    kuat: '', penguatan: '',
    init() { this.kuat = this.kuatAwal; this.penguatan = this.lemahAwal; },
    get siswa() { return this.contoh[this.idx] ?? null; },
    ganti() { this.idx = (this.idx + 1) % this.contoh.length; },
    berubah() { return this.tp.some(t => t.kktpBaru !== t.kktpAwal) || this.kuat !== this.kuatAwal || this.penguatan !== this.lemahAwal; },
    terapkanSemua() { this.tp.forEach(t => { t.kktpBaru = this.kktpDefault; }); },
    sisip(field, token) {
        const el = this.$refs[field];
        const pos = el.selectionStart ?? this[field].length;
        this[field] = this[field].slice(0, pos) + token + this[field].slice(el.selectionEnd ?? pos);
        this.$nextTick(() => { el.focus(); el.setSelectionRange(pos + token.length, pos + token.length); });
    },
    // Sama dengan RaporService::deskripsi: maksimal 2 TP ≥ KKTP tertinggi, maksimal 2 TP < KKTP terendah.
    hasil() {
        const n = this.siswa?.nilai ?? {};
        const terisi = this.tp.filter(t => n[t.id] !== undefined && n[t.id] !== null).map(t => ({ ...t, n: n[t.id], k: Number(t.kktpBaru) || 0 }));
        return {
            kuat: terisi.filter(x => x.n >= x.k).sort((a, b) => b.n - a.n).slice(0, 2),
            lemah: terisi.filter(x => x.n < x.k).sort((a, b) => a.n - b.n).slice(0, 2),
        };
    },
    deskripsiHtml() {
        const { kuat, lemah } = this.hasil();
        const teks = (xs, cls) => `<b class="${cls}">${xs.map(x => esc(x.deskripsi.replace(/\.$/, '').replace(/^./, c => c.toLowerCase()))).join('; ')}</b>`;
        const kalimat = (tpl, token, xs, cls) => esc(tpl).replace(esc(token), teks(xs, cls));
        const bagian = [kuat.length ? kalimat(this.kuat, TOKEN_KUAT, kuat, 'is-best') : '', lemah.length ? kalimat(this.penguatan, TOKEN_LEMAH, lemah, 'is-low') : ''];
        return bagian.filter(Boolean).join(' ') || '<span style="color:#6b7789">Belum ada nilai TP untuk siswa ini.</span>';
    },
    async simpan() {
        if (!this.kuat.includes(TOKEN_KUAT)) { this.error = `Templat TP terbaik harus memuat ${TOKEN_KUAT}.`; return; }
        if (!this.penguatan.includes(TOKEN_LEMAH)) { this.error = `Templat TP perlu penguatan harus memuat ${TOKEN_LEMAH}.`; return; }
        const salah = this.tp.find(t => t.kktpBaru === '' || t.kktpBaru < 0 || t.kktpBaru > 100);
        if (salah) { this.error = `KKTP ${salah.kode} harus 0–100.`; return; }
        this.sibuk = true; this.error = '';
        try {
            for (const t of this.tp.filter(t => t.kktpBaru !== t.kktpAwal)) await api(`/kurikulum/tp/${t.id}/kktp`, 'PUT', { kktp: t.kktpBaru });
            if (this.kuat !== this.kuatAwal || this.penguatan !== this.lemahAwal) {
                await api(`/kurikulum/mapel/${idMapel}`, 'PUT', { deskripsi_kuat: this.kuat.replace(TOKEN_KUAT, ':tp'), deskripsi_penguatan: this.penguatan.replace(TOKEN_LEMAH, ':tp') });
            }
            flash(`KKTP & deskripsi ${mapel} disimpan`); window.location.reload();
        } catch (e) { this.error = e.message; toast(e.message, 'error'); } finally { this.sibuk = false; }
    },
}));

/* ---------- Kurikulum · Rekap Nilai DKN (Figma 3.17) ---------- */
Alpine.data('adDkn', ({ idPeriode, kelas }) => ({
    ekspor: false, sibuk: false,
    async unduhKelas() {
        this.sibuk = true;
        try {
            // Endpoint ekspor DKN per kelas: satu berkas .xlsx untuk setiap kelas terpilih.
            for (const k of kelas) await unduh(`/kurikulum/dkn/ekspor?id_kelas=${k.id}&id_periode=${idPeriode}&format=xlsx`);
            toast(kelas.length === 1 ? `DKN Kelas ${kelas[0].nama} berhasil diekspor` : `DKN ${kelas.length} kelas berhasil diekspor`);
            this.ekspor = false;
        } catch (e) { toast(e.message, 'error'); } finally { this.sibuk = false; }
    },
}));

/* ---------- Kurikulum · Format Rapor (Figma 7.01) & pratinjau kertas rapor ---------- */
export const tanggalId = ymd => ymd ? new Date(`${ymd}T00:00:00`).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) : '';
export const kolomTp = d => [...new Set((d?.mapel ?? []).flatMap(m => Object.keys(m.tp ?? {}).map(Number)))].sort((a, b) => a - b);

Alpine.data('adFormatRapor', ({ template, contoh, form }) => ({
    template, contoh, form: structuredClone(form), awal: JSON.stringify(form), jenis: 'SAS', error: '', sibuk: false,
    berubah() { return JSON.stringify(this.form) !== this.awal; },
    get kertas() {
        const f = this.form;
        const t = this.template[this.jenis];
        const sts = this.jenis === 'STS';
        return {
            kop1: f.kop_1, kop2: f.kop_2, sekolah: f.sekolah, alamat: f.alamat, kontak: f.kontak, jenis: this.jenis,
            judul: t.judul || (sts ? 'LAPORAN HASIL BELAJAR — SUMATIF TENGAH SEMESTER' : 'LAPORAN HASIL BELAJAR'),
            d: this.contoh?.[this.jenis] ?? null, tempat: f.tempat, tanggal: tanggalId(sts ? f.tgl_sts : f.tgl_sem), komp: f.komp,
            kolomTp: sts ? kolomTp(this.contoh?.STS) : [], halaman: sts ? 1 : 2,
        };
    },
    async simpan() {
        if (!this.form.tempat.trim()) { this.error = 'Tempat cetak wajib diisi.'; return; }
        this.sibuk = true; this.error = '';
        try {
            for (const jenis of ['STS', 'SAS']) {
                const t = this.template[jenis];
                const data = { tempat_cetak: this.form.tempat.trim(), tampilkan_deskripsi: jenis === 'SAS' ? !!this.form.komp.capaian : !!t.tampilkan_deskripsi };
                if (t.id_template) await api(`/kurikulum/template-rapor/${t.id_template}`, 'PUT', data);
                else await api('/kurikulum/template-rapor', 'POST', { ...data, jenis, nama: t.nama, versi: t.versi, view: t.view, judul: t.judul, aktif: true });
            }
            flash('Format rapor disimpan'); window.location.reload();
        } catch (e) { this.error = e.message; toast(e.message, 'error'); } finally { this.sibuk = false; }
    },
}));

/* ---------- Kurikulum · Cetak & Ekspor Rapor (Figma 7.02) ---------- */
async function bukaPdf(path) {
    const response = await api(path);
    const url = URL.createObjectURL(await response.blob());
    window.open(url, '_blank');
    setTimeout(() => URL.revokeObjectURL(url), 60000);
}

Alpine.data('adCetak', ({ idPeriode, jenis, data, template, kop, kelas, terkunci, pilih, idRapor }) => ({
    terkunci, kelas, idRapor, pilihKelas: false, sibuk: false,
    get kertas() {
        const sts = jenis === 'STS';
        return { ...kop, jenis, d: data, judul: data?.judul || template.judul, tempat: data?.tempat_cetak || template.tempat_cetak || '',
            tanggal: tanggalId(kop.tanggal), kolomTp: sts ? kolomTp(data) : [], halaman: sts ? 1 : 2 };
    },
    async pdfKelas(daftar) {
        this.sibuk = true;
        try {
            for (const k of daftar) await unduh('/kurikulum/rapor/cetak-kelas', 'POST', { id_kelas: k.id, id_periode: idPeriode, format: 'pdf' });
            toast(daftar.length === 1 ? `PDF rapor ${daftar[0].nama} berhasil dibuat` : `PDF rapor ${daftar.length} kelas berhasil dibuat`);
        } catch (e) { toast(e.message, 'error'); } finally { this.sibuk = false; }
    },
    async pastikanRapor() {
        if (this.idRapor) return this.idRapor;
        const r = (await api('/kurikulum/rapor/cetak', 'POST', { id_riwayat_kelas: pilih.id, id_periode: idPeriode })).data;
        return (this.idRapor = r.id_rapor);
    },
    async unduhPdf() {
        this.sibuk = true;
        try {
            const baru = !this.idRapor;
            await unduh(`/kurikulum/rapor/${await this.pastikanRapor()}/unduh`);
            if (baru) { flash(`PDF rapor ${pilih.nama} dibuat`); window.location.reload(); }
        } catch (e) { toast(e.message, 'error'); } finally { this.sibuk = false; }
    },
    async cetakPdf() {
        this.sibuk = true;
        try { await bukaPdf(`/kurikulum/rapor/${this.idRapor}/unduh?pratinjau=1`); } catch (e) { toast(e.message, 'error'); } finally { this.sibuk = false; }
    },
}));

/* ---------- Kurikulum · Terbitkan Rapor (Figma 7.03/7.04) ---------- */
Alpine.data('adTerbitkan', ({ idPeriode, jenis, semLabel, kelas }) => ({
    kelas, pilih: [], targetIds: [], tarikKelas: null, alasan: '', error: '', sibuk: false,
    jenisLabel: jenis === 'STS' ? 'STS' : 'Semester',
    siap() { return this.kelas.filter(k => k.bisa); },
    dipilih() { return this.kelas.filter(k => this.pilih.includes(k.id)); },
    target() { return this.kelas.filter(k => this.targetIds.includes(k.id)); },
    jumlah(f) { return this.target().reduce((n, k) => n + k[f], 0); },
    tanpaOrtu() { return this.target().flatMap(k => k.tanpaOrtu); },
    pilihSemua(on) { this.pilih = on ? this.siap().map(k => k.id) : []; },
    konfirmasi(ids) { this.targetIds = [...ids]; this.error = ''; this.$dispatch('open-modal', 'terbitkan'); },
    async terbitkan() {
        this.sibuk = true; this.error = '';
        try {
            let n = 0;
            for (const k of this.target()) n += (await api('/kurikulum/rapor/terbitkan', 'POST', { id_kelas: k.id, id_periode: idPeriode })).data?.jumlah_terbit ?? 0;
            flash(`Rapor ${this.jenisLabel} ${this.target().map(k => k.nama).join(', ')} berhasil diterbitkan · ${n} rapor`); window.location.reload();
        } catch (e) { this.error = e.message; } finally { this.sibuk = false; }
    },
    tarik(id) { this.tarikKelas = this.kelas.find(k => k.id === id); this.alasan = ''; this.error = ''; this.$dispatch('open-modal', 'tarik'); },
    async simpanTarik() {
        if (this.alasan.trim().length < 5) { this.error = 'Alasan wajib diisi (minimal 5 karakter).'; return; }
        this.sibuk = true; this.error = '';
        try {
            for (const id of this.tarikKelas.idTerbit) await api(`/kurikulum/rapor/${id}/cabut`, 'POST', { alasan: this.alasan.trim() });
            flash(`Terbitan rapor ${this.tarikKelas.nama} ditarik`); window.location.reload();
        } catch (e) { this.error = e.message; } finally { this.sibuk = false; }
    },
}));

/* ---------- Kurikulum · Arsip & Versi Rapor (Figma 7.05) ---------- */
Alpine.data('adArsip', buka => ({
    buka, sibuk: false,
    async unduhVersi(id) {
        this.sibuk = true;
        try { await unduh(`/kurikulum/rapor/${id}/unduh`); } catch (e) { toast(e.message, 'error'); } finally { this.sibuk = false; }
    },
}));

/* ---------- Guru Mapel · Rekap Nilai (DKN) (Figma guru mapel 4.4 Ekspor Excel) ---------- */
Alpine.data('adRekapGuru', ({ aktif, semua }) => ({
    aktif, semua, ekspor: false, sibuk: false,
    async unduhRombel(daftar) {
        this.sibuk = true;
        try {
            for (const r of daftar) await unduh(`/guru/rombel/${r.id}/rekap/ekspor`);
            toast(daftar.length === 1 ? `DKN ${daftar[0].nama} berhasil diekspor` : `DKN ${daftar.length} rombel berhasil diekspor`);
            this.ekspor = false;
        } catch (e) { toast(e.message, 'error'); } finally { this.sibuk = false; }
    },
}));
