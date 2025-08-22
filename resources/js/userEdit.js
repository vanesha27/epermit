document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("user_edit_form");
    const saveButton = document.getElementById("simpan_button");
    const loadingModal = document.getElementById("loading-modal");
    const successModal = document.getElementById("success-modal");
    const errorModal = document.getElementById("error-modal");

    function showModal(modal) {
        modal.classList.remove(
            "opacity-0",
            "pointer-events-none",
            "hidden",
            "scale-90",
        );
        modal.classList.add("flex", "opacity-100", "scale-100");
    }

    function hideModal(modal) {
        modal.classList.add(
            "opacity-0",
            "pointer-events-none",
            "hidden",
            "scale-90",
        );
        modal.classList.remove("flex", "opacity-100", "scale-100");
    }

    const initialData = {
        nama_depan: document.getElementById("nama_depan").value,
        nama_belakang: document.getElementById("nama_belakang").value,
        username: document.getElementById("username").value,
        role: document.getElementById("role").value,
        email: document.getElementById("email").value,
    };

    function getChanges() {
        const currentData = {
            nama_depan: document.getElementById("nama_depan").value,
            nama_belakang: document.getElementById("nama_belakang").value,
            username: document.getElementById("username").value,
            role: document.getElementById("role").value,
            email: document.getElementById("email").value,
        };

        const changes = {};
        Object.keys(initialData).forEach((key) => {
            if (currentData[key] !== initialData[key]) {
                changes[key] = currentData[key];
            }
        });

        return changes;
    }

    function hasChanges() {
        return Object.keys(getChanges()).length > 0;
    }

    form.addEventListener("input", function () {
        saveButton.disabled = !hasChanges();
        saveButton.classList.toggle("cursor-not-allowed", !hasChanges());
    });

    saveButton.disabled = !hasChanges();
    saveButton.classList.toggle("cursor-not-allowed", !hasChanges());

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        const changes = getChanges();
        const userId = document.getElementById("user_id").value;

        if (Object.keys(changes).length === 0) {
            alert("Tidak ada perubahan yang dilakukan.");
            return;
        }

        // Tampilkan modal loading
        showModal(loadingModal);

        fetch("/user/edit/" + userId + "/update", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document
                    .querySelector('meta[name="csrf-token"]')
                    .getAttribute("content"),
            },
            body: JSON.stringify(changes),
        })
            .then((response) => response.json())
            .then((data) => {
                // Sembunyikan modal loading
                hideModal(loadingModal);

                if (data.success) {
                    // Tampilkan modal sukses
                    showModal(successModal);

                    // Redirect setelah 2 detik
                    setTimeout(() => {
                        window.location.href = "/user";
                    }, 2000);
                } else {
                    showModal(errorModal);

                    setTimeout(() => {
                        window.location.href = "/user";
                    }, 2000);
                }
            })
            .catch((error) => {
                console.error(error);
                hideModal(loadingModal);
                showModal(errorModal);

                setTimeout(() => {
                    hideModal(errorModal);
                }, 2000);
            });
    });
});
