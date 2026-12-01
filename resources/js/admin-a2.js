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
