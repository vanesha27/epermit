// DOM Elements
const warningModal = {
    container: document.getElementById("warningModal"),
    content: document.getElementById("modal-content"),
    backdrop: document.getElementById("modal-backdrop"),
    closeButton: document.getElementById("closeModal")
};

const successModal = {
    container: document.getElementById("successModal"),
    content: document.getElementById("success-modal-content"),
    backdrop: document.getElementById("success-modal-backdrop"),
    closeButton: document.getElementById("closeSuccessModal"),
    message: document.getElementById("success-modal-message"),
    title: document.getElementById("success-modal-title")
};

const loadingModal = document.getElementById("loadingModal");

// Warning Modal Functions
const warningModalController = {
    show() {
        warningModal.container.classList.remove("hidden");
        setTimeout(() => {
            warningModal.backdrop.classList.remove("opacity-0");
            warningModal.backdrop.classList.add("opacity-50");
            warningModal.content.classList.remove("opacity-0", "-translate-y-full");
            warningModal.content.classList.add("opacity-100", "translate-y-0");
        }, 10);
    },

    hide() {
        warningModal.backdrop.classList.remove("opacity-50");
        warningModal.backdrop.classList.add("opacity-0");
        warningModal.content.classList.remove("opacity-100", "translate-y-0");
        warningModal.content.classList.add("opacity-0", "-translate-y-full");
        setTimeout(() => {
            warningModal.container.classList.add("hidden");
        }, 300);
    }
};

// Success Modal Functions
const successModalController = {
    show(message) {
        successModal.container.classList.remove("hidden");
        successModal.message.textContent = message;
        setTimeout(() => {
            successModal.backdrop.classList.remove("opacity-0");
            successModal.backdrop.classList.add("opacity-50");
            successModal.content.classList.remove("opacity-0", "-translate-y-full");
            successModal.content.classList.add("opacity-100", "translate-y-0");
        }, 10);
    },

    hide() {
        successModal.backdrop.classList.remove("opacity-50");
        successModal.backdrop.classList.add("opacity-0");
        successModal.content.classList.remove("opacity-100", "translate-y-0");
        successModal.content.classList.add("opacity-0", "-translate-y-full");
        setTimeout(() => {
            successModal.container.classList.add("hidden");
            window.location.reload();
        }, 300);
    }
};

// Loading Modal Functions
const loadingModalController = {
    show() {
        loadingModal.classList.remove("hidden");
        loadingModal.classList.add("flex");
    },

    hide() {
        loadingModal.classList.remove("flex");
        loadingModal.classList.add("hidden");
    }
};

// Form Submission Handler
async function handleSubmit(formId) {
    const commentText = document.getElementById("comment-text").value.trim();
    
    if (!commentText) {
        warningModalController.show();
        return false;
    }

    const form = document.getElementById(formId);
    const action = formId === "approve-form" ? "approve" : "reject";
    const commentField = formId === "approve-form" ? "approve-comment" : "reject-comment";
    
    document.getElementById(commentField).value = commentText;
    
    loadingModalController.show();

    try {
        const formData = new FormData(form);
        const response = await fetch(form.action, {
            method: "POST",
            body: formData,
            headers: {
                "X-Requested-With": "XMLHttpRequest"
            }
        });

        const result = await response.json();
        loadingModalController.hide();

        if (result.success) {
            successModalController.show(`Permit berhasil di${action}.`);
        } else {
            warningModalController.show();
        }
    } catch (error) {
        console.error("Error:", error);
        loadingModalController.hide();
        warningModalController.show();
    }
}

// Event Listeners
function initializeEventListeners() {
    // Warning Modal Events
    warningModal.closeButton.addEventListener("click", warningModalController.hide);
    warningModal.container.addEventListener("click", (e) => {
        if (e.target === warningModal.container) {
            warningModalController.hide();
        }
    });

    // Success Modal Events
    successModal.closeButton.addEventListener("click", successModalController.hide);
    successModal.container.addEventListener("click", (e) => {
        if (e.target === successModal.container) {
            successModalController.hide();
        }
    });

    // Global Escape Key Handler
    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape") {
            if (!warningModal.container.classList.contains("hidden")) {
                warningModalController.hide();
            }
            if (!successModal.container.classList.contains("hidden")) {
                successModalController.hide();
            }
            if (!loadingModal.classList.contains("hidden")) {
                loadingModalController.hide();
            }
        }
    });
}

// Initialize when DOM is loaded
document.addEventListener("DOMContentLoaded", initializeEventListeners);

// Export functions for global usage
window.handleSubmit = handleSubmit;