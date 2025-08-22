document.addEventListener('DOMContentLoaded', function () {

    // Fungsi utama untuk set value radio dalam 1 tabel
    function setupPermitGlobalControl(permitId, yesControlId, noControlId, extraFunction = null) {
        const permitYes = document.getElementById(yesControlId);
        const permitNo = document.getElementById(noControlId);
        const permitTable = document.getElementById(permitId);

        // Saat 'Ya' diklik
        permitYes.addEventListener('change', function () {
            if (this.checked) {
                setRadioValue(permitTable, 'Ya');
                if (typeof extraFunction === 'function') extraFunction('Ya');
            }
        });

        // Saat 'Tidak' diklik
        permitNo.addEventListener('change', function () {
            if (this.checked) {
                setRadioValue(permitTable, 'Tidak');
                if (typeof extraFunction === 'function') extraFunction('Tidak');
            }
        });

        // Cegah user klik manual radio di tabel (tambah di sini biar rapih dan otomatis semua tabel)
        preventManualClick(permitTable);
    }

    // Fungsi untuk set semua radio pada tabel tertentu
    function setRadioValue(tableElement, value) {
        const rows = tableElement.querySelectorAll('tbody tr');
        rows.forEach(function (row) {
            const radios = row.querySelectorAll('input[type="radio"]');
            radios.forEach(function (radio) {
                if (radio.value === value) {
                    radio.checked = true;
                }
            });
        });
    }

    // Fungsi untuk mencegah klik manual radio di tabel
    function preventManualClick(tableElement) {
        const radios = tableElement.querySelectorAll('input[type="radio"]');
        radios.forEach(function (radio) {
            radio.addEventListener('click', function (e) {
                e.preventDefault(); // Blok klik manual
            });
        });
    }

    // Fungsi untuk show/hide Lampiran Lifting Plan
    function toggleLampiranLifting(value) {
        const lampiranDiv = document.getElementById('lampiranLiftingContainer'); // Bungkus input file di div ini
        const lampiranInput = document.getElementById('lampiran_lifting_plan');

        if (value === 'Ya') {
            lampiranDiv.classList.remove('hidden');
            lampiranInput.required = true;
        } else {
            lampiranDiv.classList.add('hidden');
            lampiranInput.required = false;
            lampiranInput.value = ''; // Reset file jika sebelumnya sudah upload
        }
    }

    // Daftar permit yang mau dikontrol
    setupPermitGlobalControl('coldWorkTable', 'coldPermitYes', 'coldPermitNo');       // Cold Work Permit
    setupPermitGlobalControl('hotWorkTable', 'hotPermitYes', 'hotPermitNo');         // Hot Work Permit
    setupPermitGlobalControl('heightWorkTable', 'heightPermitYes', 'heightPermitNo'); // Height Work Permit
    setupPermitGlobalControl('liftingWorkTable', 'liftingPermitYes', 'liftingPermitNo', toggleLampiranLifting); // Lifting Work Permit + Lampiran
    setupPermitGlobalControl('confineSpaceTable', 'confinePermitYes', 'confinePermitNo'); // Confine Space Work Permit

    // Awal: Sembunyikan lampiran lifting saat halaman dimuat
    toggleLampiranLifting('Tidak');
});