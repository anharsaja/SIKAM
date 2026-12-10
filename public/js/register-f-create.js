document.addEventListener('DOMContentLoaded', () => {
    const jenisPelanggaran = document.getElementById('jenis_pelanggaran');
    const bagianBerat = document.getElementById('bagianBerat');
    const bagianSedangRingan = document.getElementById('bagianSedangRingan');
    const tanggalMulaiBerat = document.getElementById('tanggal_mulai_berat');
    const hasilBerat = document.getElementById('hasilBerat');
    const hasilSelesaiTutupan = document.getElementById('hasil_selesai_tutupan');
    const hasilMulaiLarangan = document.getElementById('hasil_mulai_larangan');
    const hasilSelesaiLarangan = document.getElementById('hasil_selesai_larangan');
    const hasilSelesaiPembinaan = document.getElementById('hasil_selesai_pembinaan');
    const hasilSelesaiRegisterFBerat = document.getElementById('hasil_selesai_register_f_berat');
    const containerHukuman = document.getElementById('containerHukuman');
    const tambahHukuman = document.getElementById('btnTambahHukuman');
    const form = document.getElementById('registerFForm');

    if (!jenisPelanggaran || !bagianBerat || !bagianSedangRingan || !form) {
        return;
    }

    function formatDate(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    function parseDate(value) {
        if (!value) return null;
        const [year, month, day] = value.split('-').map(Number);
        return new Date(year, month - 1, day);
    }

    function addDays(date, days) {
        const result = new Date(date.getTime());
        result.setDate(result.getDate() + days);
        return result;
    }

    function addMonths(date, months) {
        const result = new Date(date.getTime());
        result.setMonth(result.getMonth() + months);
        return result;
    }

    function updateJenisPelanggaran() {
        const isBerat = jenisPelanggaran.value === 'berat';
        const isSedangRingan = ['sedang', 'ringan'].includes(jenisPelanggaran.value);

        bagianBerat.classList.toggle('hidden-section', !isBerat);
        bagianSedangRingan.classList.toggle('hidden-section', !isSedangRingan);

        bagianBerat.querySelectorAll('input, select, textarea').forEach((control) => {
            control.disabled = !isBerat;
        });
        bagianSedangRingan.querySelectorAll('input, select, textarea').forEach((control) => {
            control.disabled = !isSedangRingan;
        });
    }

    function hitungBerat() {
        const value = tanggalMulaiBerat?.value;
        if (!value) {
            hasilBerat?.classList.add('hidden');
            return;
        }

        const tanggalMulai = parseDate(value);
        const selesaiTutupan = addDays(tanggalMulai, 11);
        const mulaiLarangan = addDays(selesaiTutupan, 1);
        const selesaiLarangan = addDays(mulaiLarangan, 11);
        const selesaiPembinaan = addDays(mulaiLarangan, 29);
        const selesaiRegisterF = addMonths(selesaiTutupan, 13);

        if (hasilSelesaiTutupan) hasilSelesaiTutupan.value = formatDate(selesaiTutupan);
        if (hasilMulaiLarangan) hasilMulaiLarangan.value = formatDate(mulaiLarangan);
        if (hasilSelesaiLarangan) hasilSelesaiLarangan.value = formatDate(selesaiLarangan);
        if (hasilSelesaiPembinaan) hasilSelesaiPembinaan.value = formatDate(selesaiPembinaan);
        if (hasilSelesaiRegisterFBerat) hasilSelesaiRegisterFBerat.value = formatDate(selesaiRegisterF);
        hasilBerat?.classList.remove('hidden');
    }

    function hitungItemHukuman(item) {
        const jumlah = item.querySelector('input[name="jumlah_hari[]"]');
        const tanggal = item.querySelector('input[name="tanggal_mulai_hukuman[]"]');
        const hasilBox = item.querySelector('.hasil-hukuman');
        const hasilSelesai = item.querySelector('.tanggal-selesai-hukuman');
        if (!jumlah || !tanggal || !hasilBox || !hasilSelesai) return;

        const hari = Number.parseInt(jumlah.value, 10);
        if (!tanggal.value || !hari || hari < 1) {
            hasilBox.classList.add('hidden');
            hasilSelesai.value = '';
            return;
        }

        hasilSelesai.value = formatDate(addDays(parseDate(tanggal.value), hari - 1));
        hasilBox.classList.remove('hidden');
    }

    function pasangEventHukuman(item) {
        const jumlah = item.querySelector('input[name="jumlah_hari[]"]');
        const tanggal = item.querySelector('input[name="tanggal_mulai_hukuman[]"]');
        jumlah?.addEventListener('input', () => hitungItemHukuman(item));
        tanggal?.addEventListener('change', () => hitungItemHukuman(item));
    }

    function updateNomorHukuman() {
        const semua = containerHukuman.querySelectorAll('.hukuman-item');
        semua.forEach((item, index) => {
            const nomor = item.querySelector('.nomor-hukuman');
            const judul = item.querySelector('.judul-hukuman');
            const tombolHapus = item.querySelector('.btn-hapus-hukuman');
            if (nomor) nomor.textContent = index + 1;
            if (judul) judul.textContent = `Ketentuan Hukuman ${index + 1}`;
            if (tombolHapus) {
                tombolHapus.classList.toggle('hidden', semua.length <= 1);
                tombolHapus.classList.toggle('flex', semua.length > 1);
            }
        });
    }

    function hapusItem(tombol) {
        const item = tombol.closest('.hukuman-item');
        if (item) {
            item.remove();
            updateNomorHukuman();
        }
    }

    tambahHukuman?.addEventListener('click', () => {
        const itemPertama = containerHukuman.querySelector('.hukuman-item');
        if (!itemPertama) return;

        const itemBaru = itemPertama.cloneNode(true);
        const select = itemBaru.querySelector('select[name="parameter_hukuman[]"]');
        const jumlah = itemBaru.querySelector('input[name="jumlah_hari[]"]');
        const tanggal = itemBaru.querySelector('input[name="tanggal_mulai_hukuman[]"]');
        const hasilBox = itemBaru.querySelector('.hasil-hukuman');
        const hasilSelesai = itemBaru.querySelector('.tanggal-selesai-hukuman');
        const tombolHapus = itemBaru.querySelector('.btn-hapus-hukuman');

        if (select) select.value = '';
        if (jumlah) jumlah.value = '';
        if (tanggal) tanggal.value = '';
        hasilBox?.classList.add('hidden');
        if (hasilSelesai) hasilSelesai.value = '';

        if (tombolHapus) {
            tombolHapus.classList.remove('hidden');
            tombolHapus.classList.add('flex');
            tombolHapus.addEventListener('click', () => hapusItem(tombolHapus));
        }

        containerHukuman.appendChild(itemBaru);
        pasangEventHukuman(itemBaru);
        updateNomorHukuman();
    });

    containerHukuman?.querySelectorAll('.btn-hapus-hukuman').forEach((tombol) => {
        tombol.addEventListener('click', () => hapusItem(tombol));
    });

    tanggalMulaiBerat?.addEventListener('change', hitungBerat);
    jenisPelanggaran.addEventListener('change', updateJenisPelanggaran);

    const hukumanPertama = containerHukuman?.querySelector('.hukuman-item');
    if (hukumanPertama) pasangEventHukuman(hukumanPertama);

    form.addEventListener('submit', (event) => {
        const jenis = jenisPelanggaran.value;

        if (jenis === 'berat' && !tanggalMulaiBerat?.value) {
            event.preventDefault();
            alert('Silakan masukkan tanggal mulai tutupan sunyi.');
            return;
        }

        if (['sedang', 'ringan'].includes(jenis)) {
            const semuaHukuman = containerHukuman.querySelectorAll('.hukuman-item');
            if (semuaHukuman.length === 0) {
                event.preventDefault();
                alert('Minimal harus ada satu ketentuan hukuman.');
                return;
            }

            const valid = Array.from(semuaHukuman).every((item) => {
                const parameter = item.querySelector('select[name="parameter_hukuman[]"]');
                const jumlah = item.querySelector('input[name="jumlah_hari[]"]');
                const tanggal = item.querySelector('input[name="tanggal_mulai_hukuman[]"]');
                return parameter?.value && jumlah?.value && Number.parseInt(jumlah.value, 10) >= 1 && tanggal?.value;
            });

            if (!valid) {
                event.preventDefault();
                alert('Setiap ketentuan hukuman wajib diisi lengkap: ketentuan hukuman, jumlah hari, dan tanggal mulai hukuman.');
            }
        }
    });

    updateJenisPelanggaran();
    updateNomorHukuman();
    if (jenisPelanggaran.value === 'berat' && tanggalMulaiBerat?.value) hitungBerat();
    containerHukuman?.querySelectorAll('.hukuman-item').forEach(hitungItemHukuman);
});
