let reqId;  // Variabel untuk menyimpan req_id

// Event listener untuk tombol yang membuka modal approve
document.querySelectorAll('[data-modal-toggle="approve_modal"]').forEach(button => {
    button.addEventListener('click', function() {
        reqId = this.getAttribute('data-id');  // Simpan req_id dari tombol yang diklik
    });
});

// Event listener untuk tombol approve
document.getElementById('approve_button').addEventListener('click', function() {
    if (!reqId) {
        alert('Terjadi kesalahan, data tidak ditemukan.');
        return;
    }

    // Tampilkan modal loading
    showModal('loading-modal');

    // Mengirimkan permintaan POST ke server
    fetch('/approve-request/' + reqId, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ req_id: reqId })
    })
    .then(response => response.json())
    .then(data => {
        // Sembunyikan modal loading
        hideModal('loading-modal');

        if (data.success) {
            // Tampilkan modal sukses
            showModal('success-modal');

            // Setelah 2 detik, tutup modal sukses dan refresh halaman
            setTimeout(() => {
                hideModal('success-modal');
                location.reload();
            }, 2000);
        } else {
            alert('Terjadi kesalahan. Coba lagi.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        hideModal('loading-modal');
        alert('Terjadi kesalahan. Coba lagi.');
    });
});

// Fungsi untuk menampilkan modal
function showModal(modalId) {
    const modal = document.getElementById(modalId);
    modal.classList.remove( 'pointer-events-none', 'hidden');
    modal.classList.add('flex');
}

// Fungsi untuk menyembunyikan modal
function hideModal(modalId) {
    const modal = document.getElementById(modalId);
    modal.classList.add( 'pointer-events-none');
    modal.classList.remove('flex');
}