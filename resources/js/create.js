import intlTelInput from 'intl-tel-input';
import 'intl-tel-input/styles';

document.addEventListener('DOMContentLoaded', function () {
    const appEl = document.getElementById('booking-app');
    const bookingForm = document.getElementById('booking-form');
    const hargaDewasa = Number(
        appEl?.dataset.hargaDewasa ||
        bookingForm?.dataset.hargaDewasa ||
        document.getElementById('harga_dewasa')?.value ||
        35000
    );

    // Peta kuota harian dari database: { "2026-12-20": 19, "2026-12-21": 3 }
    const kuotaMap = JSON.parse(appEl?.dataset.kuotaMap || '{}');

    // Elemen Hidden Input Form
    const formStepInput = document.getElementById('form-step-input');
    const jamKunjunganInput = document.getElementById('jam_kunjungan');
    const inputJumlahDewasa = document.getElementById('jumlah_dewasa');
    const inputJumlahAnak = document.getElementById('jumlah_anak');
    const inputJumlahTiket = document.getElementById('jumlah_tiket');
    const inputJumlahPeserta = document.getElementById('jumlah_peserta');

    // Elemen Tanggal & Jam Kunjungan
    const tanggalWrapper = document.getElementById('tanggal-picker-wrapper');
    const tanggalDisplay = document.getElementById('tanggal_display');
    const tanggalInput = document.getElementById('tanggal_kunjungan');
    const errTanggal = document.getElementById('error-tanggal');
    const errSlot = document.getElementById('error-jam') || document.getElementById('error-slot');
    const errTiket = document.getElementById('error-tiket');
    const infoKuota = document.getElementById('info-kuota');

    // Elemen Jumlah Kunjungan (Stepper)
    const countDewasaEl = document.getElementById('count-dewasa');
    const countAnakEl = document.getElementById('count-anak');
    const btnMinusDewasa = document.getElementById('btn-minus-dewasa');
    const btnPlusDewasa = document.getElementById('btn-plus-dewasa');
    const btnMinusAnak = document.getElementById('btn-minus-anak');
    const btnPlusAnak = document.getElementById('btn-plus-anak');

    // Wadah Form Pengunjung Dinamis
    const allTicketForms = document.getElementById('all-ticket-forms');

    // Elemen Ringkasan Samping
    const sideDateEl = document.getElementById('side-summary-date');
    const sideSlotEl = document.getElementById('side-summary-slot');
    const sideTiketCountEl = document.getElementById('side-summary-tiket-count');
    const sideDewasaEl = document.getElementById('side-summary-dewasa');
    const sideAnakEl = document.getElementById('side-summary-anak');
    const sideTotalEl = document.getElementById('side-summary-total');

    // Elemen Step 1 & Step 2
    const step1Content = document.getElementById('step-1-content');
    const step2Content = document.getElementById('step-2-content');
    const btnLanjutStep1 = document.getElementById('btn-lanjut-step-1');

    // State Pemesanan
    const state = {
        date: tanggalInput?.value || '',
        slot: jamKunjunganInput?.value || '',
        dewasa: Math.max(1, Number(inputJumlahDewasa?.value || 1)),
        anak: Math.max(0, Number(inputJumlahAnak?.value || 0)),
    };

    let dewasaEntries = [{
        nama: '',
        kelamin: '',
        umur: '',
        agama: '',
        warga_negara: '',
        kode_negara: '+62',
        whatsapp: '',
        email: '',
    }];
    let anakEntries = [];

    // Menyimpan data kepadatan slot dari API: { "08.00 – 09.00": { status, terpesan, kapasitas }, ... }
    let slotDensityMap = {};
    let densityPopupTimer = null;

    // Instance intl-tel-input untuk dropdown kode negara semua negara
    let itiInstance = null;

    function getDialCodeFromIti() {
        try {
            if (itiInstance && typeof itiInstance.getSelectedCountryData === 'function') {
                const data = itiInstance.getSelectedCountryData();
                if (data?.dialCode) return `+${data.dialCode}`;
            }
        } catch (e) {
            // abaikan
        }
        return allTicketForms?.querySelector('input[name="dewasa[0][kode_negara]"]')?.value || '+62';
    }

    function initPhoneInput() {
        const waInput = allTicketForms?.querySelector('.ticket-whatsapp');
        if (!waInput) return;

        try {
            const prevCountry = (itiInstance && typeof itiInstance.getSelectedCountryData === 'function')
                ? (itiInstance.getSelectedCountryData()?.iso2 || 'id')
                : 'id';

            if (itiInstance && typeof itiInstance.destroy === 'function') {
                itiInstance.destroy();
            }
            itiInstance = null;

            itiInstance = intlTelInput(waInput, {
                initialCountry: prevCountry,
                preferredCountries: ['id', 'sg', 'my', 'au', 'us', 'gb', 'jp', 'kr'],
                separateDialCode: true,
                autoPlaceholder: 'aggressive',
            });

            const syncDialCode = () => {
                const dialInput = allTicketForms?.querySelector('input[name="dewasa[0][kode_negara]"]');
                if (dialInput) {
                    const code = getDialCodeFromIti();
                    dialInput.value = code;
                    if (dewasaEntries[0]) dewasaEntries[0].kode_negara = code;
                }
            };

            waInput.addEventListener('countrychange', syncDialCode);
            syncDialCode();
        } catch (err) {
            console.warn('intlTelInput gagal dimuat:', err);
        }
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function formatIndonesianDate(dateStr) {
        if (!dateStr) return '-';
        const parts = dateStr.split('-');
        if (parts.length !== 3) return dateStr;

        const dateObj = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
        if (Number.isNaN(dateObj.getTime())) return dateStr;

        return new Intl.DateTimeFormat('id-ID', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric',
        }).format(dateObj);
    }

    // Ambil sisa kuota untuk tanggal yang dipilih (null jika tanggal belum dipilih, undefined jika belum dibuka)
    function getSisaKuota() {
        if (!state.date) return null;
        return Object.prototype.hasOwnProperty.call(kuotaMap, state.date)
            ? Number(kuotaMap[state.date])
            : undefined;
    }

 // Warna kotak jam berdasarkan status kepadatan
    function getSlotColorClasses(status, isActive) {
        if (status === 'Padat' || status === 'Penuh' || status === 'Ramai') {
            return isActive
                ? 'bg-[#dc2626] border-[#b91c1c] text-white ring-2 ring-offset-1 ring-[#dc2626]'
                : 'bg-[#fef2f2] border-[#fca5a5] text-[#991b1b] hover:bg-[#fee2e2]';
        }
        if (status === 'Sedang' || status === 'Cukup Padat') {
            return isActive
                ? 'bg-[#D9B96E] border-[#b89644] text-[#1c3b2b] ring-2 ring-offset-1 ring-[#D9B96E]'
                : 'bg-[#D9B96E]/25 border-[#D9B96E] text-[#714912] hover:bg-[#D9B96E]/40';
        }
        // Default: Lengang (Hijau #D3DDD3)
        return isActive
            ? 'bg-[#1c3b2b] border-[#1c3b2b] text-white ring-2 ring-offset-1 ring-[#1c3b2b]'
            : 'bg-[#D3DDD3]/45 border-[#D3DDD3] text-[#1c3b2b] hover:bg-[#D3DDD3]/75';
    }
    // Terapkan warna + status aktif ke semua tombol jam
    function applySlotStyles() {
        document.querySelectorAll('.slot-btn').forEach((btn) => {
            const label = btn.dataset.slot || btn.textContent.trim();
            const isActive = btn.classList.contains('is-active');
            const info = slotDensityMap[label];
            const status = info ? info.status : 'Lengang';

            btn.className = `slot-btn shrink-0 snap-start min-w-[140px] h-[44px] px-4 flex flex-row justify-center items-center gap-[6px] rounded-[8px] border text-[12px] font-['Inter'] font-[500] transition-all duration-300 cursor-pointer ${isActive ? 'is-active' : ''} ${getSlotColorClasses(status, isActive)}`;

            // Paksa warna aktif & teks agar tidak pernah kalah oleh CSS/Tailwind
            if (isActive) {
                if (status === 'Padat' || status === 'Penuh' || status === 'Ramai') {
                    btn.style.backgroundColor = '#dc2626';
                    btn.style.borderColor = '#b91c1c';
                    btn.style.color = '#ffffff';
                } else if (status === 'Sedang' || status === 'Cukup Padat') {
                    btn.style.backgroundColor = '#D9B96E';
                    btn.style.borderColor = '#b89644';
                    btn.style.color = '#1c3b2b';
                } else {
                    btn.style.backgroundColor = '#1c3b2b';
                    btn.style.borderColor = '#1c3b2b';
                    btn.style.color = '#ffffff';
                }
            } else {
                btn.style.backgroundColor = '';
                btn.style.borderColor = '';
                btn.style.color = '';
            }

            const checkIcon = btn.querySelector('.check-icon');
            if (checkIcon) {
                checkIcon.classList.toggle('hidden', !isActive);
                checkIcon.classList.toggle('inline-flex', isActive);
            }
        });
    }



    // Notifikasi inline di bawah deretan jam + panggil pop-up toast
    function updateWarningBox(selectedSlotLabel) {
        const boxEl = document.getElementById('slot-density-warning');
        const dotEl = document.getElementById('slot-density-dot');
        const msgEl = document.getElementById('slot-density-message');
        if (!boxEl || !dotEl || !msgEl) return;

        const info = slotDensityMap[selectedSlotLabel];
        if (!info) {
            boxEl.classList.add('hidden');
            return;
        }

        if (info.status === 'Padat' || info.status === 'Penuh' || info.status === 'Ramai') {
            const pesan = `Pukul ${selectedSlotLabel} pengunjung sangat padat — perkiraan waktu tunggu cukup lama.`;
            dotEl.className = 'h-2.5 w-2.5 shrink-0 rounded-full bg-[#dc2626]';
            boxEl.className = "mt-1 flex items-center gap-2 rounded-[8px] border border-[#fecaca] bg-[#fef2f2] px-3.5 py-2.5 text-[12px] text-[#991b1b] font-['Inter'] transition-all duration-300";
            msgEl.textContent = pesan;

            showDensityPopup(`Pukul ${selectedSlotLabel} · Padat`, pesan, 'padat');
        } else if (info.status === 'Sedang' || info.status === 'Cukup Padat') {
            const pesan = `Pukul ${selectedSlotLabel} pengunjung mulai cukup ramai — ada kemungkinan waktu tunggu lebih lama.`;
            dotEl.className = 'h-2.5 w-2.5 shrink-0 rounded-full bg-[#D9B96E]';
            boxEl.className = "mt-1 flex items-center gap-2 rounded-[8px] border border-[#D9B96E] bg-[#D9B96E]/20 px-3.5 py-2.5 text-[12px] text-[#5c4310] font-['Inter'] transition-all duration-300";
            msgEl.textContent = pesan;

            showDensityPopup(`Pukul ${selectedSlotLabel} · Cukup Padat`, pesan, 'cukup-padat');
        } else {
            const pesan = 'Pengunjung masih sepi, suasana santai — waktu masih sangat fleksibel untuk dipilih.';
            dotEl.className = 'h-2.5 w-2.5 shrink-0 rounded-full bg-[#1c3b2b]';
            boxEl.className = "mt-1 flex items-center gap-2 rounded-[8px] border border-[#b8c6b8] bg-[#D3DDD3]/55 px-3.5 py-2.5 text-[12px] text-[#1c3b2b] font-['Inter'] transition-all duration-300";
            msgEl.textContent = pesan;

            showDensityPopup(`Pukul ${selectedSlotLabel} · Lengang`, pesan, 'lengang');
        }
    }

    // Animasi muncul bertahap + auto-scroll pelan (berhenti saat disentuh/di-hover)
    function playSlotsIntroAnimation() {
        const container = document.getElementById('slots-container');
        const buttons = document.querySelectorAll('.slot-btn');
        if (!container || buttons.length === 0) return;

        // 1. Muncul perlahan satu per satu dari kiri ke kanan
        buttons.forEach((btn, idx) => {
            setTimeout(() => {
                btn.classList.remove('opacity-0', 'translate-y-2');
                btn.classList.add('opacity-100', 'translate-y-0');
            }, idx * 80);
        });

        // 2. Scroll perlahan ke kanan lalu kembali agar user tahu bisa di-scroll
        let userInteracted = false;
        const stopAuto = () => { userInteracted = true; };
        container.addEventListener('pointerdown', stopAuto, { once: true });
        container.addEventListener('wheel', stopAuto, { once: true });
        container.addEventListener('touchstart', stopAuto, { once: true });

        setTimeout(() => {
            if (userInteracted || container.scrollWidth <= container.clientWidth) return;
            container.scrollTo({ left: 160, behavior: 'smooth' });

            setTimeout(() => {
                if (!userInteracted) {
                    container.scrollTo({ left: 0, behavior: 'smooth' });
                }
            }, 1200);
        }, buttons.length * 80 + 300);
    }

    async function fetchKepadatanSlot(tanggalYmd) {
        if (!tanggalYmd) return;

        try {
            const res = await fetch(`/api/kepadatan-slot?tanggal=${encodeURIComponent(tanggalYmd)}`);
            if (!res.ok) return;

            const data = await res.json();
            slotDensityMap = {};

            (data.slots || []).forEach((slot) => {
                slotDensityMap[slot.label] = slot;
            });

            applySlotStyles();
            if (state.slot) updateWarningBox(state.slot);
        } catch (err) {
            console.error('Gagal mengambil kepadatan slot:', err);
        }
    }

    // Simpan isi form pengunjung sebelum render ulang saat jumlah tiket berubah
    function syncEntriesFromDOM() {
        if (!allTicketForms) return;

        allTicketForms.querySelectorAll('.ticket-entry-card[data-type="dewasa"]').forEach((card) => {
            const idx = Number(card.dataset.typeIndex);
            const dialCode = getDialCodeFromIti();

            dewasaEntries[idx] = {
                nama: card.querySelector('.ticket-nama')?.value || '',
                kelamin: card.querySelector('.ticket-kelamin')?.value || '',
                umur: card.querySelector('.ticket-umur')?.value || '',
                agama: card.querySelector('.ticket-agama')?.value || '',
                warga_negara: card.querySelector('.ticket-warga-negara')?.value || '',
                kode_negara: idx === 0 ? dialCode : '+62',
                whatsapp: idx === 0 ? (card.querySelector('.ticket-whatsapp')?.value || '') : '',
                email: idx === 0 ? (card.querySelector('.ticket-email')?.value || '') : '',
            };
        });

        allTicketForms.querySelectorAll('.ticket-entry-card[data-type="anak"]').forEach((card) => {
            const idx = Number(card.dataset.typeIndex);
            anakEntries[idx] = {
                nama: card.querySelector('.ticket-nama')?.value || '',
                kelamin: card.querySelector('.ticket-kelamin')?.value || '',
                umur: card.querySelector('.ticket-umur')?.value || '',
                agama: card.querySelector('.ticket-agama')?.value || '',
                warga_negara: card.querySelector('.ticket-warga-negara')?.value || '',
            };
        });
    }

    // Sesuaikan panjang array entry dengan jumlah tiket dewasa & anak
    function resizeEntries() {
        while (dewasaEntries.length < state.dewasa) {
            dewasaEntries.push({
                nama: '',
                kelamin: '',
                umur: '',
                agama: '',
                warga_negara: '',
                kode_negara: '+62',
                whatsapp: '',
                email: '',
            });
        }
        dewasaEntries = dewasaEntries.slice(0, state.dewasa);

        while (anakEntries.length < state.anak) {
            anakEntries.push({ nama: '', kelamin: '', umur: '', agama: '', warga_negara: '' });
        }
        anakEntries = anakEntries.slice(0, state.anak);
    }

    // Render kartu input data untuk setiap pengunjung
    function renderTicketForms() {
        if (!allTicketForms) return;
        resizeEntries();

        const cardsHtml = [];

        // 1. Kartu Pemesan Utama & Pengunjung Dewasa Lainnya
        for (let i = 0; i < state.dewasa; i++) {
            const isPrimary = i === 0;
            const entry = dewasaEntries[i] || {};
            const title = isPrimary
                ? 'Data Pemesan Utama (Tiket 1)'
                : `Data Pengunjung Dewasa ${i}`;

            cardsHtml.push(`
                <div class="ticket-entry-card w-full p-[28px] bg-[#ffffff] border border-[#dfe3db] rounded-[12px] flex flex-col gap-[18px]"
                     data-type="dewasa"
                     data-type-index="${i}"
                     style="box-shadow:0px 4px 20px 0px rgba(28,59,43,0.03)">

                    <div class="flex items-center justify-between gap-2">
                        <h3 class="font-['Instrument_Serif'] font-[400] text-[26px] sm:text-[28px] text-[#1c3b2b] leading-tight">
                            ${title}
                        </h3>
                        <span class="px-2.5 py-1 rounded-full bg-[#eef2eb] font-['Inter'] font-[500] text-[11px] text-[#1c3b2b]">
                            Dewasa
                        </span>
                    </div>

                    <div class="flex flex-col gap-[8px]">
                        <label class="font-['Inter'] font-[500] text-[12px] text-[#1c3b2b]">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                            name="dewasa[${i}][nama]"
                            value="${escapeHtml(entry.nama)}"
                            placeholder="Masukkan nama lengkap sesuai identitas"
                            class="ticket-nama h-[46px] px-[14px] bg-[#ffffff] border border-[#dfe3db] rounded-[8px] font-['Inter'] text-[13px] text-[#243c30] placeholder-[#748077]/60 focus:outline-none focus:border-[#1c3b2b]">
                        <p class="field-error hidden text-xs text-red-600 font-medium"></p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-[16px]">
                        <div class="flex flex-col gap-[8px]">
                            <label class="font-['Inter'] font-[500] text-[12px] text-[#1c3b2b]">
                                Jenis Kelamin <span class="text-red-500">*</span>
                            </label>
                            <select name="dewasa[${i}][kelamin]"
                                class="ticket-kelamin h-[46px] px-[14px] bg-[#ffffff] border border-[#dfe3db] rounded-[8px] font-['Inter'] text-[13px] text-[#243c30] focus:outline-none focus:border-[#1c3b2b]">
                                <option value="">Pilih jenis kelamin</option>
                                <option value="Laki-laki" ${entry.kelamin === 'Laki-laki' ? 'selected' : ''}>Laki-laki</option>
                                <option value="Perempuan" ${entry.kelamin === 'Perempuan' ? 'selected' : ''}>Perempuan</option>
                            </select>
                            <p class="field-error hidden text-xs text-red-600 font-medium"></p>
                        </div>

                        <div class="flex flex-col gap-[8px]">
                            <label class="font-['Inter'] font-[500] text-[12px] text-[#1c3b2b]">
                                Umur (Tahun) <span class="text-red-500">*</span>
                            </label>
                            <input type="number"
                                name="dewasa[${i}][umur]"
                                min="5"
                                max="120"
                                value="${escapeHtml(entry.umur)}"
                                placeholder="Contoh: 24"
                                class="ticket-umur h-[46px] px-[14px] bg-[#ffffff] border border-[#dfe3db] rounded-[8px] font-['Inter'] text-[13px] text-[#243c30] placeholder-[#748077]/60 focus:outline-none focus:border-[#1c3b2b]">
                            <p class="field-error hidden text-xs text-red-600 font-medium"></p>
                        </div>
                    </div>

                    ${isPrimary ? `
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-[16px]">
                        <div class="flex flex-col gap-[8px]">
                            <label class="font-['Inter'] font-[500] text-[12px] text-[#1c3b2b]">
                                Nomor WhatsApp <span class="text-red-500">*</span>
                            </label>
                            <input type="hidden" name="dewasa[0][kode_negara]" value="${escapeHtml(entry.kode_negara || '+62')}">
                            <input type="tel"
                                name="dewasa[0][whatsapp]"
                                value="${escapeHtml(entry.whatsapp)}"
                                placeholder="81234567890"
                                class="ticket-whatsapp w-full h-[46px] px-[12px] bg-[#ffffff] border border-[#dfe3db] rounded-[8px] font-['Inter'] text-[13px] text-[#243c30] placeholder-[#748077]/60 focus:outline-none focus:border-[#1c3b2b]">
                            <p class="field-error hidden text-xs text-red-600 font-medium"></p>
                        </div>

                        <div class="flex flex-col gap-[8px]">
                            <label class="font-['Inter'] font-[500] text-[12px] text-[#1c3b2b]">
                                Email Aktif <span class="text-[#748077] font-[400]">(opsional)</span>
                            </label>
                            <input type="email"
                                name="dewasa[0][email]"
                                value="${escapeHtml(entry.email)}"
                                placeholder="nama@email.com"
                                class="ticket-email h-[46px] px-[14px] bg-[#ffffff] border border-[#dfe3db] rounded-[8px] font-['Inter'] text-[13px] text-[#243c30] placeholder-[#748077]/60 focus:outline-none focus:border-[#1c3b2b]">
                            <p class="field-error hidden text-xs text-red-600 font-medium"></p>
                        </div>
                    </div>
                    ` : ''}

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-[16px]">
                        <div class="flex flex-col gap-[8px]">
                            <label class="font-['Inter'] font-[500] text-[12px] text-[#1c3b2b]">
                                Agama <span class="text-red-500">*</span>
                            </label>
                            <select name="dewasa[${i}][agama]"
                                class="ticket-agama h-[46px] px-[14px] bg-[#ffffff] border border-[#dfe3db] rounded-[8px] font-['Inter'] text-[13px] text-[#243c30] focus:outline-none focus:border-[#1c3b2b]">
                                <option value="">Pilih agama</option>
                                <option value="Hindu" ${entry.agama === 'Hindu' ? 'selected' : ''}>Hindu</option>
                                <option value="Islam" ${entry.agama === 'Islam' ? 'selected' : ''}>Islam</option>
                                <option value="Kristen" ${entry.agama === 'Kristen' ? 'selected' : ''}>Kristen Protestan</option>
                                <option value="Katolik" ${entry.agama === 'Katolik' ? 'selected' : ''}>Katolik</option>
                                <option value="Buddha" ${entry.agama === 'Buddha' ? 'selected' : ''}>Buddha</option>
                                <option value="Konghucu" ${entry.agama === 'Konghucu' ? 'selected' : ''}>Konghucu</option>
                                <option value="Tidak Memberitahu" ${entry.agama === 'Tidak Memberitahu' ? 'selected' : ''}>Tidak Memberitahu</option>
                            </select>
                            <p class="field-error hidden text-xs text-red-600 font-medium"></p>
                        </div>

                        <div class="flex flex-col gap-[8px]">
                            <label class="font-['Inter'] font-[500] text-[12px] text-[#1c3b2b]">
                                Warga Negara <span class="text-red-500">*</span>
                            </label>
                            <select name="dewasa[${i}][warga_negara]"
                                class="ticket-warga-negara h-[46px] px-[14px] bg-[#ffffff] border border-[#dfe3db] rounded-[8px] font-['Inter'] text-[13px] text-[#243c30] focus:outline-none focus:border-[#1c3b2b]">
                                <option value="">Pilih warga negara</option>
                                <option value="WNI" ${entry.warga_negara === 'WNI' ? 'selected' : ''}>WNI (Warga Negara Indonesia)</option>
                                <option value="WNA" ${entry.warga_negara === 'WNA' ? 'selected' : ''}>WNA (Warga Negara Asing)</option>
                            </select>
                            <p class="field-error hidden text-xs text-red-600 font-medium"></p>
                        </div>
                    </div>
                </div>
            `);
        }

        // 2. Kartu Pengunjung Anak - Anak (< 5 Tahun)
        for (let j = 0; j < state.anak; j++) {
            const entry = anakEntries[j] || {};

            cardsHtml.push(`
                <div class="ticket-entry-card w-full p-[28px] bg-[#ffffff] border border-[#dfe3db] rounded-[12px] flex flex-col gap-[18px]"
                     data-type="anak"
                     data-type-index="${j}"
                     style="box-shadow:0px 4px 20px 0px rgba(28,59,43,0.03)">

                    <div class="flex items-center justify-between gap-2">
                        <h3 class="font-['Instrument_Serif'] font-[400] text-[26px] sm:text-[28px] text-[#1c3b2b] leading-tight">
                            Data Pengunjung Anak - Anak ${j + 1}
                        </h3>
                        <span class="px-2.5 py-1 rounded-full bg-[rgba(217,185,110,0.22)] font-['Inter'] font-[500] text-[11px] text-[#714912]">
                            Gratis (&lt; 5 Tahun)
                        </span>
                    </div>

                    <div class="flex flex-col gap-[8px]">
                        <label class="font-['Inter'] font-[500] text-[12px] text-[#1c3b2b]">
                            Nama Lengkap Anak <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                            name="anak[${j}][nama]"
                            value="${escapeHtml(entry.nama)}"
                            placeholder="Masukkan nama lengkap anak"
                            class="ticket-nama h-[46px] px-[14px] bg-[#ffffff] border border-[#dfe3db] rounded-[8px] font-['Inter'] text-[13px] text-[#243c30] placeholder-[#748077]/60 focus:outline-none focus:border-[#1c3b2b]">
                        <p class="field-error hidden text-xs text-red-600 font-medium"></p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-[16px]">
                        <div class="flex flex-col gap-[8px]">
                            <label class="font-['Inter'] font-[500] text-[12px] text-[#1c3b2b]">
                                Jenis Kelamin <span class="text-red-500">*</span>
                            </label>
                            <select name="anak[${j}][kelamin]"
                                class="ticket-kelamin h-[46px] px-[14px] bg-[#ffffff] border border-[#dfe3db] rounded-[8px] font-['Inter'] text-[13px] text-[#243c30] focus:outline-none focus:border-[#1c3b2b]">
                                <option value="">Pilih jenis kelamin</option>
                                <option value="Laki-laki" ${entry.kelamin === 'Laki-laki' ? 'selected' : ''}>Laki-laki</option>
                                <option value="Perempuan" ${entry.kelamin === 'Perempuan' ? 'selected' : ''}>Perempuan</option>
                            </select>
                            <p class="field-error hidden text-xs text-red-600 font-medium"></p>
                        </div>

                        <div class="flex flex-col gap-[8px]">
                            <label class="font-['Inter'] font-[500] text-[12px] text-[#1c3b2b]">
                                Umur (0 - 4 Tahun) <span class="text-red-500">*</span>
                            </label>
                            <input type="number"
                                name="anak[${j}][umur]"
                                min="0"
                                max="4"
                                value="${escapeHtml(entry.umur)}"
                                placeholder="Contoh: 3"
                                class="ticket-umur h-[46px] px-[14px] bg-[#ffffff] border border-[#dfe3db] rounded-[8px] font-['Inter'] text-[13px] text-[#243c30] placeholder-[#748077]/60 focus:outline-none focus:border-[#1c3b2b]">
                            <p class="field-error hidden text-xs text-red-600 font-medium"></p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-[16px]">
                        <div class="flex flex-col gap-[8px]">
                            <label class="font-['Inter'] font-[500] text-[12px] text-[#1c3b2b]">
                                Agama <span class="text-red-500">*</span>
                            </label>
                            <select name="anak[${j}][agama]"
                                class="ticket-agama h-[46px] px-[14px] bg-[#ffffff] border border-[#dfe3db] rounded-[8px] font-['Inter'] text-[13px] text-[#243c30] focus:outline-none focus:border-[#1c3b2b]">
                                <option value="">Pilih agama</option>
                                <option value="Hindu" ${entry.agama === 'Hindu' ? 'selected' : ''}>Hindu</option>
                                <option value="Islam" ${entry.agama === 'Islam' ? 'selected' : ''}>Islam</option>
                                <option value="Kristen" ${entry.agama === 'Kristen' ? 'selected' : ''}>Kristen Protestan</option>
                                <option value="Katolik" ${entry.agama === 'Katolik' ? 'selected' : ''}>Katolik</option>
                                <option value="Buddha" ${entry.agama === 'Buddha' ? 'selected' : ''}>Buddha</option>
                                <option value="Konghucu" ${entry.agama === 'Konghucu' ? 'selected' : ''}>Konghucu</option>
                                <option value="Tidak Memberitahu" ${entry.agama === 'Tidak Memberitahu' ? 'selected' : ''}>Tidak Memberitahu</option>
                            </select>
                            <p class="field-error hidden text-xs text-red-600 font-medium"></p>
                        </div>

                        <div class="flex flex-col gap-[8px]">
                            <label class="font-['Inter'] font-[500] text-[12px] text-[#1c3b2b]">
                                Warga Negara <span class="text-red-500">*</span>
                            </label>
                            <select name="anak[${j}][warga_negara]"
                                class="ticket-warga-negara h-[46px] px-[14px] bg-[#ffffff] border border-[#dfe3db] rounded-[8px] font-['Inter'] text-[13px] text-[#243c30] focus:outline-none focus:border-[#1c3b2b]">
                                <option value="">Pilih warga negara</option>
                                <option value="WNI" ${entry.warga_negara === 'WNI' ? 'selected' : ''}>WNI (Warga Negara Indonesia)</option>
                                <option value="WNA" ${entry.warga_negara === 'WNA' ? 'selected' : ''}>WNA (Warga Negara Asing)</option>
                            </select>
                            <p class="field-error hidden text-xs text-red-600 font-medium"></p>
                        </div>
                    </div>
                </div>
            `);
        }

        allTicketForms.innerHTML = cardsHtml.join('');
        initPhoneInput();
    }

    // Perbarui tampilan angka stepper, badge sisa kuota, tombol +/-/Lanjut, dan ringkasan biaya
    function updateAllSummaries() {
        const totalTiket = state.dewasa + state.anak;
        const totalBiaya = state.dewasa * hargaDewasa;
        const sisaKuota = getSisaKuota();

        if (inputJumlahDewasa) inputJumlahDewasa.value = state.dewasa;
        if (inputJumlahAnak) inputJumlahAnak.value = state.anak;
        if (inputJumlahTiket) inputJumlahTiket.value = totalTiket;
        if (inputJumlahPeserta) inputJumlahPeserta.value = totalTiket;
        if (jamKunjunganInput) jamKunjunganInput.value = state.slot;

        if (countDewasaEl) countDewasaEl.textContent = state.dewasa;
        if (countAnakEl) countAnakEl.textContent = state.anak;

        if (infoKuota) {
            if (sisaKuota === null) {
                infoKuota.textContent = 'Pilih tanggal kunjungan';
                infoKuota.className = 'px-3 py-1 rounded-full text-[12px] font-["Inter"] font-[500] bg-[#f3f5f1] text-[#1c3b2b]';
            } else if (sisaKuota === undefined) {
                infoKuota.textContent = 'Jadwal belum dibuka';
                infoKuota.className = 'px-3 py-1 rounded-full text-[12px] font-["Inter"] font-[500] bg-red-100 text-red-700';
            } else if (sisaKuota <= 0) {
                infoKuota.textContent = 'Diperkirakan padat (tetap bisa pesan)';
                infoKuota.className = 'px-3 py-1 rounded-full text-[12px] font-["Inter"] font-[500] bg-amber-100 text-amber-800';
            } else {
                infoKuota.textContent = `Sisa kuota ideal: ${sisaKuota} orang`;
                infoKuota.className = 'px-3 py-1 rounded-full text-[12px] font-["Inter"] font-[500] bg-[#e6efe9] text-[#1c3b2b]';
            }
        }

        if (errTiket) {
            if (sisaKuota === undefined) {
                errTiket.textContent = 'Kuota kunjungan untuk tanggal ini belum dibuka oleh pengelola.';
                errTiket.classList.remove('hidden');
            } else {
                errTiket.classList.add('hidden');
            }
        }

        if (btnMinusDewasa) {
            const disabled = state.dewasa <= 1;
            btnMinusDewasa.disabled = disabled;
            btnMinusDewasa.classList.toggle('opacity-35', disabled);
            btnMinusDewasa.classList.toggle('cursor-not-allowed', disabled);
        }

        if (btnMinusAnak) {
            const disabled = state.anak <= 0;
            btnMinusAnak.disabled = disabled;
            btnMinusAnak.classList.toggle('opacity-35', disabled);
            btnMinusAnak.classList.toggle('cursor-not-allowed', disabled);
        }

        // Soft limit: maksimal 20 tiket per transaksi tanpa diblokir oleh sisaKuota
        const plusDisabled = totalTiket >= 20;

        [btnPlusDewasa, btnPlusAnak].forEach((btn) => {
            if (!btn) return;
            btn.disabled = plusDisabled;
            btn.classList.toggle('opacity-35', plusDisabled);
            btn.classList.toggle('cursor-not-allowed', plusDisabled);
            btn.classList.toggle('cursor-pointer', !plusDisabled);
        });

        const lanjutDisabled = sisaKuota === undefined;
        if (btnLanjutStep1) {
            btnLanjutStep1.disabled = lanjutDisabled;
            btnLanjutStep1.classList.toggle('opacity-50', lanjutDisabled);
            btnLanjutStep1.classList.toggle('cursor-not-allowed', lanjutDisabled);
        }

        if (sideDateEl) sideDateEl.textContent = formatIndonesianDate(state.date);
        if (sideSlotEl) sideSlotEl.textContent = state.slot || '-';
        if (sideTiketCountEl) sideTiketCountEl.textContent = `${totalTiket}`;
        if (sideDewasaEl) sideDewasaEl.textContent = `${state.dewasa} x Rp.${hargaDewasa.toLocaleString('id-ID')}`;
        if (sideAnakEl) sideAnakEl.textContent = `${state.anak} x Gratis`;
        if (sideTotalEl) sideTotalEl.textContent = `Rp. ${totalBiaya.toLocaleString('id-ID')}`;
    }

    document.querySelectorAll('.btn-qty').forEach((btn) => {
        btn.addEventListener('click', function () {
            const target = this.dataset.target;
            const action = this.dataset.action;
            const totalSaatIni = state.dewasa + state.anak;

            syncEntriesFromDOM();

            if (target === 'dewasa') {
                if (action === 'plus' && totalSaatIni < 20 && state.dewasa < 20) {
                    state.dewasa += 1;
                } else if (action === 'minus' && state.dewasa > 1) {
                    state.dewasa -= 1;
                }
            } else if (target === 'anak') {
                if (action === 'plus' && totalSaatIni < 20 && state.anak < 20) {
                    state.anak += 1;
                } else if (action === 'minus' && state.anak > 0) {
                    state.anak -= 1;
                }
            }

            renderTicketForms();
            updateAllSummaries();
        });
    });

    if (tanggalDisplay && tanggalInput) {
        tanggalDisplay.value = tanggalInput.value ? formatIndonesianDate(tanggalInput.value) : '';

        tanggalWrapper?.addEventListener('click', function () {
            if (typeof tanggalInput.showPicker === 'function') {
                try {
                    tanggalInput.showPicker();
                } catch (err) {
                    tanggalInput.focus();
                }
            } else {
                tanggalInput.focus();
            }
        });

        tanggalInput.addEventListener('change', function () {
            state.date = this.value;
            tanggalDisplay.value = this.value ? formatIndonesianDate(this.value) : '';
            if (this.value) {
                errTanggal?.classList.add('hidden');
                tanggalWrapper?.classList.remove('border-red-500');
            }

            updateAllSummaries();
            fetchKepadatanSlot(this.value);
        });
    }

    const slotButtons = document.querySelectorAll('.slot-btn');

    function setActiveSlotButton(selectedBtn) {
        slotButtons.forEach((b) => b.classList.remove('is-active'));
        selectedBtn.classList.add('is-active');
        applySlotStyles();
    }

    if (slotButtons.length > 0) {
        slotButtons.forEach((btn) => {
            btn.addEventListener('click', function () {
                // Warning: wajib pilih tanggal dulu sebelum pilih jam
                if (!state.date) {
                    tanggalWrapper?.classList.add('border-red-500');
                    if (errTanggal) {
                        errTanggal.textContent = 'Silakan pilih tanggal kunjungan terlebih dahulu sebelum memilih jam.';
                        errTanggal.classList.remove('hidden');
                    }
                    showDensityPopup(
                        'Tanggal Belum Dipilih',
                        'Silakan pilih tanggal kunjungan terlebih dahulu untuk melihat kepadatan dan memilih jam.',
                        'warning-error'
                    );
                    tanggalWrapper?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return;
                }

                setActiveSlotButton(this);
                state.slot = this.dataset.slot || this.textContent.trim();
                if (jamKunjunganInput) jamKunjunganInput.value = state.slot;

                errSlot?.classList.add('hidden');
                updateAllSummaries();
                updateWarningBox(state.slot);
            });
        });
    }

    function showFieldError(inputEl, message) {
        if (!inputEl) return;
        const container = inputEl.closest('.flex-col');
        const errEl = container?.querySelector('.field-error');
        inputEl.classList.add('border-red-500');
        if (errEl) {
            errEl.textContent = message;
            errEl.classList.remove('hidden');
        }
    }

    function clearFieldErrors() {
        allTicketForms?.querySelectorAll('.border-red-500').forEach((el) => el.classList.remove('border-red-500'));
        allTicketForms?.querySelectorAll('.field-error').forEach((el) => {
            el.textContent = '';
            el.classList.add('hidden');
        });
    }

    allTicketForms?.addEventListener('input', function (e) {
        const target = e.target;
        if (target.classList.contains('border-red-500')) {
            target.classList.remove('border-red-500');
            const errEl = target.closest('.flex-col')?.querySelector('.field-error');
            if (errEl) {
                errEl.textContent = '';
                errEl.classList.add('hidden');
            }
        }
    });

    allTicketForms?.addEventListener('change', function (e) {
        const target = e.target;
        if (target.classList.contains('border-red-500')) {
            target.classList.remove('border-red-500');
            const errEl = target.closest('.flex-col')?.querySelector('.field-error');
            if (errEl) {
                errEl.textContent = '';
                errEl.classList.add('hidden');
            }
        }
    });

    function validateStep1() {
        let isValid = true;
        clearFieldErrors();

        if (!state.date) {
            isValid = false;
            tanggalWrapper?.classList.add('border-red-500');
            if (errTanggal) {
                errTanggal.textContent = 'Silakan pilih tanggal kunjungan terlebih dahulu.';
                errTanggal.classList.remove('hidden');
            }
        } else {
            const sisaKuota = getSisaKuota();
            if (sisaKuota === undefined) {
                isValid = false;
                if (errTiket) {
                    errTiket.textContent = 'Kuota kunjungan untuk tanggal ini belum dibuka oleh pengelola.';
                    errTiket.classList.remove('hidden');
                }
            }
        }

        if (!state.slot) {
            isValid = false;
            if (errSlot) {
                errSlot.textContent = 'Silakan pilih jam kunjungan terlebih dahulu.';
                errSlot.classList.remove('hidden');
            }
        }

        allTicketForms?.querySelectorAll('.ticket-entry-card').forEach((card) => {
            const type = card.dataset.type;
            const idx = Number(card.dataset.typeIndex);

            const namaInput = card.querySelector('.ticket-nama');
            const kelaminInput = card.querySelector('.ticket-kelamin');
            const umurInput = card.querySelector('.ticket-umur');
            const agamaInput = card.querySelector('.ticket-agama');
            const wargaNegaraInput = card.querySelector('.ticket-warga-negara');

            if (!namaInput?.value.trim()) {
                isValid = false;
                showFieldError(namaInput, 'Nama lengkap wajib diisi.');
            }

            if (!kelaminInput?.value) {
                isValid = false;
                showFieldError(kelaminInput, 'Jenis kelamin wajib dipilih.');
            }

            const umurVal = umurInput?.value;
            if (umurVal === '' || umurVal === null) {
                isValid = false;
                showFieldError(umurInput, 'Umur wajib diisi.');
            } else if (type === 'dewasa' && Number(umurVal) < 5) {
                isValid = false;
                showFieldError(umurInput, 'Umur tiket dewasa minimal 5 tahun.');
            } else if (type === 'anak' && (Number(umurVal) < 0 || Number(umurVal) > 4)) {
                isValid = false;
                showFieldError(umurInput, 'Tiket anak gratis khusus usia di bawah 5 tahun (0–4 tahun).');
            }

            if (type === 'dewasa' && idx === 0) {
                const waInput = card.querySelector('.ticket-whatsapp');
                const emailInput = card.querySelector('.ticket-email');

                if (!waInput?.value.trim()) {
                    isValid = false;
                    showFieldError(waInput, 'Nomor WhatsApp wajib diisi.');
                }

                // Email opsional: hanya validasi format jika diisi
                const emailVal = emailInput?.value.trim() || '';
                if (emailVal && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) {
                    isValid = false;
                    showFieldError(emailInput, 'Format email tidak valid.');
                }
            }

            if (!agamaInput?.value) {
                isValid = false;
                showFieldError(agamaInput, 'Agama wajib dipilih.');
            }

            if (!wargaNegaraInput?.value) {
                isValid = false;
                showFieldError(wargaNegaraInput, 'Warga negara wajib dipilih.');
            }
        });

        return isValid;
    }

    btnLanjutStep1?.addEventListener('click', function () {
        syncEntriesFromDOM();

        if (!validateStep1()) {
            const firstError = document.querySelector('.border-red-500, #error-jam:not(.hidden), #error-tiket:not(.hidden)');
            firstError?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }

        if (formStepInput) formStepInput.value = '2';
        step1Content?.classList.add('hidden');
        step2Content?.classList.remove('hidden');
        window.scrollTo({ top: 0, behavior: 'smooth' });

        document.dispatchEvent(new CustomEvent('booking:step-changed', {
            detail: {
                step: 2,
                state: { ...state },
                dewasaEntries: [...dewasaEntries],
                anakEntries: [...anakEntries],
                hargaDewasa,
                formattedDate: formatIndonesianDate(state.date),
                formattedSlot: state.slot,
            },
        }));
    });

    document.addEventListener('click', function (e) {
        if (e.target.closest('#btn-back-step-2')) {
            if (formStepInput) formStepInput.value = '1';
            step2Content?.classList.add('hidden');
            step1Content?.classList.remove('hidden');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });

    renderTicketForms();
    updateAllSummaries();
    playSlotsIntroAnimation();
    if (state.date) {
        fetchKepadatanSlot(state.date);
    }
});