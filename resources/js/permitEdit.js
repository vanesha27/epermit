document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("form-edit");
    const saveButton = document.getElementById("save-button");
    const loadingModal = document.getElementById("loading-modal");
    const successModal = document.getElementById("success-modal");
    const warningModal = document.getElementById("warning-modal");

    let isChanged = false;

    // Cek jika ada perubahan pada form
    form.addEventListener("input", function () {
        isChanged = true;
    });

    saveButton.addEventListener("click", function (event) {
        if (!isChanged) {
            event.preventDefault();
            showModal(warningModal); // Tampilkan modal warning
        
            setTimeout(() => {
                hideModal(warningModal);
            }, 2000); // Modal tertutup otomatis setelah 2 detik
        
            return;
        }        

        event.preventDefault(); // Hindari submit langsung
        showModal(loadingModal);

        setTimeout(() => {
            hideModal(loadingModal);
            showModal(successModal);

            setTimeout(() => {
                form.submit(); // Kirim form setelah modal sukses muncul
            }, 2000);
        }, 1500);
    });

    function showModal(modal) {
        modal.classList.remove("hidden");
        modal.classList.add("flex", "opacity-0", "scale-90");

        setTimeout(() => {
            modal.classList.remove("opacity-0", "scale-90");
            modal.classList.add("opacity-100", "scale-100");
        }, 50);
    }

    function hideModal(modal) {
        modal.classList.remove("opacity-100", "scale-100");
        modal.classList.add("opacity-0", "scale-90");

        setTimeout(() => {
            modal.classList.add("hidden");
            modal.classList.remove("flex");
        }, 300);
    }
});