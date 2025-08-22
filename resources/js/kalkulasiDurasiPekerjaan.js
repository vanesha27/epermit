// Ambil elemen input tanggal mulai, tanggal selesai, dan durasi
const tanggalMulai = document.getElementById('tanggal_pekerjaan_mulai');
const tanggalSelesai = document.getElementById('tanggal_pekerjaan_selesai');
const durasiPekerjaan = document.getElementById('durasi_pekerjaan');

// Set tanggal mulai dan tanggal selesai agar tidak bisa lebih awal dari hari ini
const today = new Date().toISOString().split('T')[0];
tanggalMulai.setAttribute('min', today);
tanggalSelesai.setAttribute('min', today);

// Simpan nilai sebelumnya
let prevTanggalMulai = tanggalMulai.value;
let prevTanggalSelesai = tanggalSelesai.value;

// Event listener untuk tanggal mulai
tanggalMulai.addEventListener('change', function () {
    const mulai = new Date(tanggalMulai.value);

    // Set tanggal selesai minimal = tanggal mulai
    tanggalSelesai.setAttribute('min', tanggalMulai.value);

    // Set tanggal selesai maksimal = tanggal mulai + 6 hari
    const maxSelesai = new Date(mulai);
    maxSelesai.setDate(mulai.getDate() + 6); // 6 hari setelah mulai (total durasi max 7 hari)
    const maxSelesaiStr = maxSelesai.toISOString().split('T')[0];
    tanggalSelesai.setAttribute('max', maxSelesaiStr);

    // Jika tanggal selesai sekarang di luar range baru, reset tanggal selesai
    const selesaiSekarang = new Date(tanggalSelesai.value);
    if (tanggalSelesai.value && (selesaiSekarang < mulai || selesaiSekarang > maxSelesai)) {
        alert(`Tanggal selesai harus antara ${tanggalMulai.value} dan ${maxSelesaiStr}`);
        tanggalSelesai.value = ''; // Kosongkan agar user pilih ulang
        durasiPekerjaan.value = ''; // Reset durasi
    }

    hitungDurasi(); // Hitung durasi jika memungkinkan
    prevTanggalMulai = tanggalMulai.value; // Simpan nilai terbaru
});

// Event listener untuk tanggal selesai
tanggalSelesai.addEventListener('change', function () {
    const mulai = new Date(tanggalMulai.value);
    const selesai = new Date(tanggalSelesai.value);

    // Validasi tanggal selesai tidak lebih dari max 6 hari setelah mulai
    const maxSelesai = new Date(mulai);
    maxSelesai.setDate(mulai.getDate() + 6);

    if (selesai < mulai || selesai > maxSelesai) {
        alert(`Tanggal selesai harus antara ${tanggalMulai.value} dan ${maxSelesai.toISOString().split('T')[0]}`);
        tanggalSelesai.value = prevTanggalSelesai; // Kembalikan ke sebelumnya
        durasiPekerjaan.value = ''; // Reset durasi
    } else {
        hitungDurasi(); // Hitung durasi jika valid
        prevTanggalSelesai = tanggalSelesai.value; // Simpan nilai terbaru
    }
});

// Fungsi hitung durasi
function hitungDurasi() {
    if (tanggalMulai.value && tanggalSelesai.value) {
        const mulai = new Date(tanggalMulai.value);
        const selesai = new Date(tanggalSelesai.value);

        const selisihWaktu = selesai - mulai;
        const selisihHari = Math.ceil(selisihWaktu / (1000 * 60 * 60 * 24)) + 1; // +1 agar hitung mulai & selesai termasuk

        durasiPekerjaan.value = selisihHari; // Set durasi
    } else {
        durasiPekerjaan.value = ''; // Reset jika salah satu kosong
    }
}