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
