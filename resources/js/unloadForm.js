document.addEventListener("DOMContentLoaded", function () {
        let formChanged = false;

        // Deteksi perubahan di form
        document.querySelectorAll("input, textarea, select").forEach((element) => {
            element.addEventListener("input", function () {
                formChanged = true;
            });
        });

        // Munculkan peringatan sebelum menutup halaman
        window.addEventListener("beforeunload", function (e) {
            if (formChanged) {
                e.preventDefault();
                e.returnValue = "Perubahan yang belum disimpan akan hilang. Apakah Anda yakin ingin keluar?";
            }
        });
    });