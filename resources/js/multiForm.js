document.addEventListener("DOMContentLoaded", function () {
    const steps = document.querySelectorAll(".form-step");
    let currentStep = 0;

    function updateStep() {
        steps.forEach((step, index) => {
            step.classList.toggle("hidden", index !== currentStep);
            step.classList.toggle("active", index === currentStep);
        });

        // Gunakan fallback untuk browser yang tidak mendukung smooth scroll
        try {
            window.scrollTo({ top: 0, behavior: "smooth" });
        } catch (error) {
            window.scrollTo(0, 0);
        }
    }

    function formatFieldName(name) {
        return name
            .replace(/_/g, " ")
            .replace(/\b\w/g, (char) => char.toUpperCase());
    }

    function validateStep(stepIndex) {
        const currentStepElement = steps[stepIndex];
        const inputs = currentStepElement.querySelectorAll("input, select, textarea");
        let isValid = true;
        let missingFields = [];

        inputs.forEach((input) => {
            if (input.required) {
                let label = formatFieldName(input.name);
                if (input.type === "file") {
                    if (input.files.length === 0) {
                        isValid = false;
                        missingFields.push(label);
                        input.classList.add("border-red-500");
                    } else {
                        input.classList.remove("border-red-500");
                    }
                } else if (input.type === "email") {
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (input.value.trim() === "" || !emailRegex.test(input.value.trim())) {
                        isValid = false;
                        missingFields.push(label + " (format email tidak valid)");
                        input.classList.add("border-red-500");
                    } else {
                        input.classList.remove("border-red-500");
                    }
                } else {
                    if (input.value.trim() === "") {
                        isValid = false;
                        missingFields.push(label);
                        input.classList.add("border-red-500");
                    } else {
                        input.classList.remove("border-red-500");
                    }
                }
            }
        });

        if (!isValid) {
            const errorList = document.getElementById("error-list");
            errorList.innerHTML = "";
            missingFields.forEach((field) => {
                const li = document.createElement("li");
                li.textContent = ` ${field} harus diisi`;
                errorList.appendChild(li);
            });

            showModal("null-alert-modal");
        }

        return isValid;
    }

    function showModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove("hidden");
            modal.classList.add("flex");
        }
    }

    function hideModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add("hidden");
            modal.classList.remove("flex");
        }
    }

    // Event handlers untuk tombol navigasi
    document.querySelectorAll(".next").forEach((button) => {
        button.addEventListener("click", () => {
            if (validateStep(currentStep) && currentStep < steps.length - 1) {
                currentStep++;
                updateStep();
            }
        });
    });

    document.querySelectorAll(".previous").forEach((button) => {
        button.addEventListener("click", () => {
            if (currentStep > 0) {
                currentStep--;
                updateStep();
            }
        });
    });

    // Event handler untuk submit form
    document
        .querySelector('button[type="submit"]')
        .addEventListener("click", (event) => {
            event.preventDefault();

            if (!validateStep(currentStep)) {
                return;
            }

            const form = document.querySelector("form");
            const formData = new FormData(form);

            // Tampilkan modal loading
            showModal("loadingSubmitModal");

            // Progress indikator jika ada file upload
            const fileInputs = form.querySelectorAll('input[type="file"]');
            const hasFiles = Array.from(fileInputs).some(input => input.files.length > 0);
            
            if (hasFiles && window.XMLHttpRequest) {
                const xhr = new XMLHttpRequest();
                xhr.open(form.method, form.action, true);
                xhr.setRequestHeader("X-Requested-With", "XMLHttpRequest");
                
                xhr.upload.onprogress = function(e) {
                    if (e.lengthComputable) {
                        const percentComplete = (e.loaded / e.total) * 100;
                        // Update progress jika ada elemen progress
                        const progressElement = document.getElementById("uploadProgress");
                        if (progressElement) {
                            progressElement.value = percentComplete;
                            progressElement.textContent = percentComplete.toFixed(0) + '%';
                        }
                    }
                };
                
                xhr.onload = function() {
                    hideModal("loadingSubmitModal");
                    
                    let response;
                    try {
                        if (xhr.getResponseHeader("Content-Type").includes("application/json")) {
                            response = JSON.parse(xhr.responseText);
                        } else {
                            throw new Error("Respons server bukan dalam format JSON");
                        }
                    } catch (e) {
                        showErrorMessage("Format respons server tidak valid: " + e.message);
                        return;
                    }
                    
                    if (xhr.status >= 200 && xhr.status < 300) {
                        if (response.success) {
                            showModal("successSubmitModal");
                            setTimeout(() => {
                                hideModal("successSubmitModal");
                                location.reload();
                            }, 2000);
                        } else {
                            showErrorMessage("Terjadi kesalahan: " + (response.message || "Form gagal dikirim."));
                        }
                    } else {
                        showErrorMessage("Server Error: " + xhr.status + " " + xhr.statusText);
                    }
                };
                
                xhr.onerror = function() {
                    hideModal("loadingSubmitModal");
                    showErrorMessage("Terjadi kesalahan jaringan. Periksa koneksi Anda.");
                };
                
                xhr.send(formData);
            } else {
                // Gunakan fetch API sebagai fallback
                fetch(form.action, {
                    method: form.method,
                    body: formData,
                    headers: {
                        "X-Requested-With": "XMLHttpRequest"
                    }
                })
                .then(response => {
                    const contentType = response.headers.get("Content-Type");
                    if (contentType && contentType.includes("application/json")) {
                        if (!response.ok) {
                            throw new Error(`HTTP error! Status: ${response.status}`);
                        }
                        return response.json();
                    } else {
                        throw new Error("Respons server bukan dalam format JSON");
                    }
                })
                .then(data => {
                    hideModal("loadingSubmitModal");
                    if (data.success) {
                        showModal("successSubmitModal");
                        setTimeout(() => {
                            hideModal("successSubmitModal");
                            location.reload();
                        }, 2000);
                    } else {
                        showErrorMessage("Terjadi kesalahan: " + (data.message || "Form gagal dikirim."));
                    }
                })
                .catch(error => {
                    hideModal("loadingSubmitModal");
                    showErrorMessage("Terjadi kesalahan: " + error.message);
                    console.error("Fetch error:", error);
                });
            }
        });

    // Fungsi untuk menampilkan pesan error
    function showErrorMessage(message) {
        const errorModal = document.getElementById("error-modal");
        const errorMessage = document.getElementById("error-message");
        
        if (errorModal && errorMessage) {
            errorMessage.textContent = message;
            showModal("error-modal");
        } else {
            alert(message);
        }
    }

    document.getElementById("close-modal").addEventListener("click", function () {
        hideModal("null-alert-modal");
    });
    

    // Event handlers untuk tombol tutup modal
    document.querySelectorAll("[data-modal]").forEach(button => {
        button.addEventListener("click", function () {
            const modalId = button.getAttribute("data-modal");
            hideModal(modalId);
        });
    });
    

    // Tutup modal dengan ESC key
    document.addEventListener("keydown", function(event) {
        if (event.key === "Escape") {
            document.querySelectorAll(".modal").forEach(modal => {
                if (!modal.classList.contains("hidden")) {
                    modal.classList.add("hidden");
                    modal.classList.remove("flex");
                }
            });
        }
    });

    // Inisialisasi langkah pertama
    updateStep();
});