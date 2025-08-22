// Fungsi untuk modal
function showSuccessModal() {
  const modal = document.getElementById('successModal');
  const backdrop = document.getElementById('modal-backdrop');
  
  modal.classList.remove('hidden');
  backdrop.classList.remove('hidden');
  backdrop.classList.add('modal-backdrop-enter');
  
  // Redirect setelah 2 detik
  setTimeout(() => {
      closeModal(modal, backdrop);
      window.location.href = '/welcome';
  }, 2500);
}

function showErrorModal() {
  const modal = document.getElementById('errorModal');
  const backdrop = document.getElementById('modal-backdrop');

  modal.classList.remove('hidden');
  backdrop.classList.remove('hidden');

  setTimeout(() => {
      modal.classList.add('hidden');
      backdrop.classList.add('hidden');
  }, 2500); // Sembunyikan setelah 2 detik
}

// Fungsi umum untuk menutup modal
function closeModal(modal, backdrop) {
  if (!modal || !backdrop) return;

  // Tambahkan efek transisi sebelum menyembunyikan
  modal.classList.add('opacity-0');
  backdrop.classList.add('opacity-0');

  setTimeout(() => {
      modal.classList.add('hidden');
      backdrop.classList.add('hidden');
      modal.classList.remove('opacity-0');
      backdrop.classList.remove('opacity-0', 'modal-backdrop-enter', 'modal-backdrop-leave');
  }, 200); // Waktu harus sesuai dengan CSS transition
}

// Fungsi untuk menutup modal error
function closeErrorModal() {
  const modal = document.getElementById('errorModal');
  const backdrop = document.getElementById('modal-backdrop');
  closeModal(modal, backdrop);
}

// Fungsi untuk menutup modal sukses
function closeSuccessModal() {
  const modal = document.getElementById('successModal');
  const backdrop = document.getElementById('modal-backdrop');
  closeModal(modal, backdrop);
}

function showLogoutSuccessModal() {
  document.getElementById('successModal').classList.remove('hidden');
  document.getElementById('modal-backdrop').classList.remove('hidden');
  document.getElementById('modal-backdrop').classList.add('modal-backdrop-enter');
  
  // Update pesan di modal
  const modalTitle = document.querySelector('#successModal h3');
  const modalMessage = document.querySelector('#successModal p');
  if (modalTitle) modalTitle.textContent = 'Logout Berhasil!';
  if (modalMessage) modalMessage.textContent = 'Anda telah berhasil keluar dari sistem.';
  
  // Hilangkan modal setelah 2 detik
  setTimeout(() => {
      closeSuccessModal();
  }, 2500);
}

// Event listener untuk backdrop click
document.getElementById('modal-backdrop').addEventListener('click', function () {
  const errorModal = document.getElementById('errorModal');
  const successModal = document.getElementById('successModal');

  if (!errorModal.classList.contains('hidden')) {
      closeErrorModal();
  } else if (!successModal.classList.contains('hidden')) {
      closeSuccessModal();
  }
});

// Login animation handler
const loginButton = document.getElementById('loginButton');
const loginDiv = document.getElementById('loginDiv');

if (loginButton && loginDiv) {
  loginButton.addEventListener('click', function() {
      loginDiv.classList.remove('div-animasi');
  });
}

// Check status saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
  const status = document.querySelector('meta[name="login-status"]')?.content;
  
  if (status === 'success') {
      showSuccessModal();
  } else if (status === 'error') {
      showErrorModal();
  } else if (status === 'success-logout') {
      showLogoutSuccessModal();
  }
});

// Escape key handler
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
      const errorModal = document.getElementById('errorModal');
      const successModal = document.getElementById('successModal');
      
      if (!errorModal.classList.contains('hidden')) {
          closeErrorModal();
      } else if (!successModal.classList.contains('hidden')) {
          closeSuccessModal();
      }
  }
});