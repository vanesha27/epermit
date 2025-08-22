document.addEventListener('DOMContentLoaded', function () {
    // Function reusable untuk semua dropdown
    function setupDropdown(selectId, inputNamaId, inputEmailId, emailHiddenId, placeholderText) {
        const selectEl = document.getElementById(selectId);
        const inputNamaLain = document.getElementById(inputNamaId);
        const inputEmailLain = document.getElementById(inputEmailId);
        const emailHidden = document.getElementById(emailHiddenId);

        // Init Choices.js
        const choices = new Choices(selectEl, {
            searchEnabled: true,
            itemSelectText: '',
            placeholder: true,
            placeholderValue: placeholderText
        });

        // Handle perubahan pilihan
        function handleChange() {
            const selectedOption = selectEl.options[selectEl.selectedIndex];
            if (selectEl.value === 'lainnya') {
                inputNamaLain.classList.remove('hidden');
                inputEmailLain.classList.remove('hidden');
                inputNamaLain.focus();
                emailHidden.value = ''; // Kosongkan email
            } else {
                inputNamaLain.classList.add('hidden');
                inputEmailLain.classList.add('hidden');
                inputNamaLain.value = '';
                inputEmailLain.value = '';
                emailHidden.value = selectedOption.getAttribute('data-email') || '';
            }
        }

        // Event listener untuk select
        selectEl.addEventListener('change', handleChange);

        // Input manual nama
        inputNamaLain.addEventListener('input', function () {
            selectEl.value = 'lainnya';
            choices.setChoiceByValue('lainnya');
        });

        // Input manual email
        inputEmailLain.addEventListener('input', function () {
            emailHidden.value = this.value;
        });

        // Kosongkan semua saat load
        function clearInitialState() {
            selectEl.value = '';
            choices.setChoiceByValue('');
            inputNamaLain.classList.add('hidden');
            inputEmailLain.classList.add('hidden');
            inputNamaLain.value = '';
            inputEmailLain.value = '';
            emailHidden.value = '';
        }

        clearInitialState(); // Panggil saat load
    }

    // Init Supervisor
    setupDropdown(
        'supervisor_select',
        'input_lainnya_supervisor',
        'input_lainnya_email',
        'email_supervisor_area',
        'Pilih Supervisor / HSE'
    );

    // Init Manager
    setupDropdown(
        'manager_select',
        'input_lainnya_manager',
        'input_lainnya_email_manager',
        'email_manager_area',
        'Pilih Manager / HSE'
    );

    // Init HSE
    setupDropdown(
        'hse_select',
        'input_lainnya_hse',
        'input_lainnya_email_hse',
        'email_hse',
        'Pilih HSE'
    );
});