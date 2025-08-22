document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("form");
    const saveButton = document.getElementById("save_change");

    // Simpan nilai awal (dari server)
    const initialData = {
        password: document.getElementById("password").value,
        password_repeat: document.getElementById("repeat_password").value,
    };

    // Fungsi untuk membandingkan data form dan mengembalikan objek perubahan
    function getChanges() {
        const currentData = {
            password: document.getElementById("password").value,
            password_repeat: document.getElementById("repeat_password").value,
        };

        const changes = {};

        Object.keys(initialData).forEach((key) => {
            if (currentData[key] !== initialData[key]) {
                changes[key] = currentData[key];
            }
        });

        return changes;
    }

    // Fungsi untuk memeriksa apakah ada perubahan
    function hasChanges() {
        return Object.keys(getChanges()).length > 0;
    }

    // Tambahkan event listener pada input untuk memantau perubahan
    form.addEventListener("input", function () {
        saveButton.disabled = !hasChanges();
        saveButton.classList.toggle("cursor-not-allowed", !hasChanges());
    });

    // Disable saveButton secara manual ketika halaman dimuat pertama kali
    saveButton.disabled = !hasChanges();
    saveButton.classList.toggle("cursor-not-allowed", !hasChanges());

    
});
