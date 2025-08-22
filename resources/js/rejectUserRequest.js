document.querySelectorAll('[data-modal-target="delete_modal"]').forEach(button => {
    button.addEventListener('click', function () {
        const requestId = this.getAttribute('data-id'); // Ambil req_id dari tombol "Reject"
        document.getElementById('delete_button').setAttribute('data-id', requestId);
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const deleteButton = document.getElementById('delete_button');

    deleteButton.addEventListener('click', function () {
        const requestId = this.getAttribute('data-id'); // Ambil req_id dari tombol
        const url = `/requests/${requestId}`; // Gunakan req_id di URL
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        if (!requestId) return;

        // Tampilkan modal loading
        showModal('loading-modal');

        fetch(url, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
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
                alert(data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            hideModal('loading-modal');
            alert('Terjadi kesalahan. Coba lagi.');
        });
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