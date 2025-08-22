document.getElementById('form').addEventListener('submit', function(event) {
    const password = document.getElementById('password').value;
    const repeatPassword = document.getElementById('repeat_password').value;
    const errorMessage = document.getElementById('password-error');

    if (password !== repeatPassword) {
        event.preventDefault(); // Mencegah form submit
        errorMessage.classList.remove('hidden'); // Tampilkan pesan error
    } else {
        errorMessage.classList.add('hidden'); // Sembunyikan pesan error jika password sama
    }
});