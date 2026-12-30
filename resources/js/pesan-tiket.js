import intlTelInput from 'intl-tel-input';
import 'intl-tel-input/styles';

let itiInstance = null;

function initWaPetugas() {
    const waInput = document.getElementById('wa-petugas-input');
    const dialInput = document.getElementById('wa-kode-negara');
    if (!waInput || waInput.dataset.itiReady === '1') return;

    if (itiInstance && typeof itiInstance.destroy === 'function') {
        try {
            itiInstance.destroy();
        } catch (e) {
            // abaikan
        }
        itiInstance = null;
    }

    waInput.dataset.itiReady = '1';

    itiInstance = intlTelInput(waInput, {
        initialCountry: 'id',
        preferredCountries: ['id', 'sg', 'my', 'au', 'us', 'gb', 'jp', 'kr'],
        separateDialCode: true,
        autoPlaceholder: 'aggressive',
        dropdownContainer: document.body,
    });

    const syncDialCode = () => {
        if (!dialInput || !itiInstance) return;
        const data = itiInstance.getSelectedCountryData();
        const code = data?.dialCode ? `+${data.dialCode}` : '+62';
        dialInput.value = code;
        dialInput.dispatchEvent(new Event('input', { bubbles: true }));
    };

    waInput.addEventListener('countrychange', syncDialCode);
    syncDialCode();
}

window.addEventListener('reset-wa-petugas', () => {
    const waInput = document.getElementById('wa-petugas-input');
    const dialInput = document.getElementById('wa-kode-negara');

    if (itiInstance && typeof itiInstance.setCountry === 'function') {
        itiInstance.setCountry('id');
    }
    if (dialInput) {
        dialInput.value = '+62';
        dialInput.dispatchEvent(new Event('input', { bubbles: true }));
    }
    if (waInput) {
        waInput.value = '';
        waInput.dispatchEvent(new Event('input', { bubbles: true }));
    }
});

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initWaPetugas);
} else {
    initWaPetugas();
}

document.addEventListener('livewire:navigated', initWaPetugas);