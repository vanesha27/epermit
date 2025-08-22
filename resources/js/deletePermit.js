document.addEventListener('DOMContentLoaded', function() {
    let permitId;

    document.querySelectorAll('[data-modal-target="delete_modal"]').forEach(button => {
        button.addEventListener('click', function() {
            permitId = this.getAttribute('data-id');
            const deleteButton = document.getElementById('delete_button');
            deleteButton.setAttribute('data-id', permitId);
        });
    });

    document.getElementById('delete_button').addEventListener('click', function() {
        const deleteButtonId = this.getAttribute('data-id');

        if (deleteButtonId) {
            // Tampilkan modal loading
            const loadingModal = document.getElementById('loadingDeletePermitModal');
            loadingModal.classList.remove('hidden');
            loadingModal.classList.add('flex');

            fetch(`/permits/${deleteButtonId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            })
            .then(response => {
                // Sembunyikan modal loading
                loadingModal.classList.remove('flex');
                loadingModal.classList.add('hidden');

                // Tampilkan modal sukses
                const successModal = document.getElementById('successDeletePermitModal');
                successModal.classList.remove('hidden');
                successModal.classList.add('flex');

                setTimeout(() => {
                    successModal.classList.remove('flex'); 
                    successModal.classList.add('hidden'); 
                    window.location.href = '/permitList'; 
                }, 1500);
            })
            .catch(error => {
                console.error('Error:', error);
                // Sembunyikan modal loading jika gagal
                loadingModal.classList.remove('flex');
                loadingModal.classList.add('hidden');
            });
        }
    });
});