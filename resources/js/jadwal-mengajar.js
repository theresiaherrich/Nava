import Alpine from 'alpinejs';
import { api, toast } from './siakad-api';

const HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
const KOSONG = { id_jadwal: null, id_rombel: '', hari: 'Senin', jam_mulai: '', jam_selesai: '', ruang: '' };

Alpine.data('jadwalPage', ({ kelola }) => ({
    kelola,
    semester: null,
    rombel: [],
    jadwal: [],
    hariList: HARI,
    memuat: true,
    sibuk: false,
    error: '',
    form: { ...KOSONG },
    filterRombel: '',

    get kelasForm() {
        return this.rombel.find((r) => String(r.id_rombel) === String(this.form.id_rombel))?.kelas ?? [];
    },

    get namaRombelFilter() {
        return this.rombel.find((r) => String(r.id_rombel) === String(this.filterRombel))?.nama ?? '';
    },

    get jadwalTampil() {
        if (!this.filterRombel) return this.jadwal;
        return this.jadwal.filter((j) => String(j.id_rombel) === String(this.filterRombel));
    },

    pilihRombelForm(id) {
        this.filterRombel = id ? String(id) : '';
    },

    async muat() {
        this.memuat = true;
        this.error = '';
        try {
            const { data } = await api('/jadwal');
            this.kelola = data.kelola;
            this.semester = data.semester;
            this.rombel = data.rombel;
            this.jadwal = data.jadwal;
        } catch (e) {
            this.error = e.message;
        } finally {
            this.memuat = false;
        }
    },

    bukaTambah() {
        this.form = { ...KOSONG, id_rombel: this.rombel[0]?.id_rombel ?? '' };
        this.error = '';
    },

    bukaUbah(j) {
        this.form = {
            id_jadwal: j.id_jadwal,
            id_rombel: j.id_rombel,
            hari: j.hari,
            jam_mulai: j.jam_mulai,
            jam_selesai: j.jam_selesai,
            ruang: j.ruang ?? '',
        };
        this.error = '';
        window.scrollTo({ top: document.body.scrollHeight, behavior: 'smooth' });
    },

    async simpan() {
        this.sibuk = true;
        this.error = '';
        const payload = {
            id_rombel: Number(this.form.id_rombel),
            hari: this.form.hari,
            jam_mulai: this.form.jam_mulai,
            jam_selesai: this.form.jam_selesai,
            ruang: this.form.ruang || null,
        };
        const ubah = Boolean(this.form.id_jadwal);
        try {
            await api(ubah ? `/jadwal/${this.form.id_jadwal}` : '/jadwal', ubah ? 'PUT' : 'POST', payload);
            toast(ubah ? 'Jadwal diperbarui.' : 'Jadwal ditambahkan.');
            this.bukaTambah();
            await this.muat();
        } catch (e) {
            this.error = e.message;
        } finally {
            this.sibuk = false;
        }
    },

    async hapus(j) {
        const yakin = await this.$store.confirm.ask({
            title: 'Hapus jadwal?',
            message: `${j.hari}, ${j.jam_mulai}–${j.jam_selesai} · ${j.rombel}`,
            confirmLabel: 'Hapus',
            tone: 'danger',
        });
        if (!yakin) return;

        try {
            await api(`/jadwal/${j.id_jadwal}`, 'DELETE');
            toast('Jadwal dihapus.');
            await this.muat();
        } catch (e) {
            this.error = e.message;
        }
    },
}));
