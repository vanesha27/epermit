document.addEventListener('DOMContentLoaded', function () {
    // MSDS
    const msdsSelect = document.getElementById('msds_availibility');
    const msdsLampiranWrapper = document.getElementById('lampiran_msds_wrapper');
    const msdsLampiran = document.getElementById('lampiran_msds');

    msdsSelect.addEventListener('change', function () {
        if (this.value === 'Ya') {
            msdsLampiranWrapper.classList.remove('hidden');
            msdsLampiran.setAttribute('required', 'required');
        } else {
            msdsLampiranWrapper.classList.add('hidden');
            msdsLampiran.removeAttribute('required');
        }
    });

    // Scaffholding
    const scaffSelect = document.getElementById('scaffholding_inspect');
    const scaffLampiranWrapper = document.getElementById('lampiran_scaffholding_wrapper');
    const scaffLampiran = document.getElementById('lampiran_scaffholding');

    scaffSelect.addEventListener('change', function () {
        if (this.value === 'Ya') {
            scaffLampiranWrapper.classList.remove('hidden');
            scaffLampiran.setAttribute('required', 'required');
        } else {
            scaffLampiranWrapper.classList.add('hidden');
            scaffLampiran.removeAttribute('required');
        }
    });

    // Operating License
    const licenseSelect = document.getElementById('operating_lisence');
    const licenseLampiranWrapper = document.getElementById('lampiran_lisence_wrapper');
    const licenseLampiran = document.getElementById('lampiran_lisence');

    licenseSelect.addEventListener('change', function () {
        if (this.value === 'Ya') {
            licenseLampiranWrapper.classList.remove('hidden');
            licenseLampiran.setAttribute('required', 'required');
        } else {
            licenseLampiranWrapper.classList.add('hidden');
            licenseLampiran.removeAttribute('required');
        }
    });
});
