document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('detail-pemesanan-container');
    const cardsWrapper = document.getElementById('detail-visitor-cards');
    const totalTiketEl = document.getElementById('detail-total-tiket');
    const subtotalEl = document.getElementById('detail-subtotal');
    const totalBayarEl = document.getElementById('detail-total-pembayaran');
    const btnBack = document.getElementById('btn-back-step-2');
    const btnBayar = document.getElementById('btn-bayar-sekarang');
    const btnBayarLabel = document.getElementById('btn-bayar-label');

    const hargaDewasa = parseInt(container?.dataset.hargaDewasa || '35000', 10);

    function escapeHtml(val) {
        return String(val ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function formatRupiah(nominal) {
        return 'Rp' + Number(nominal || 0).toLocaleString('id-ID');
    }

    function formatRupiahTitik(nominal) {
        return 'Rp. ' + Number(nominal || 0).toLocaleString('id-ID');
    }

    function formatTanggalIndonesia(rawDate) {
        if (!rawDate) return '-';
        const d = new Date(rawDate);
        if (Number.isNaN(d.getTime())) return rawDate;

        return new Intl.DateTimeFormat('id-ID', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric',
        }).format(d);
    }

    const iconTicketSvg = `
        <svg width="17" height="13" viewBox="0 0 17 13" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M2.39117 4.45942C1.96918 4.03741 1.39683 3.80033 0.800049 3.80033V2.30016C0.800049 1.90229 0.958097 1.52071 1.23942 1.23938C1.52075 0.958041 1.90231 0.799988 2.30017 0.799988H9.05071H14.3011C14.699 0.799988 15.0805 0.958041 15.3619 1.23938C15.6432 1.52071 15.8012 1.90229 15.8012 2.30016V3.80033C15.2045 3.80033 14.6321 4.03741 14.2101 4.45942C13.7881 4.88142 13.5511 5.45378 13.5511 6.05059C13.5511 6.64739 13.7881 7.21976 14.2101 7.64176C14.6321 8.06377 15.2045 8.30085 15.8012 8.30085V9.80102C15.8012 10.1989 15.6432 10.5805 15.3619 10.8618C15.0805 11.1431 14.699 11.3012 14.3011 11.3012H9.05071H2.30017C1.90231 11.3012 1.52075 11.1431 1.23942 10.8618C0.958097 10.5805 0.800049 10.1989 0.800049 9.80102V8.30085C1.39683 8.30085 1.96918 8.06377 2.39117 7.64176C2.81316 7.21976 3.05023 6.64739 3.05023 6.05059C3.05023 5.45378 2.81316 4.88142 2.39117 4.45942Z" fill="white"/>
            <path d="M9.05071 0.799988V2.30016M9.05071 0.799988H14.3011C14.699 0.799988 15.0805 0.958041 15.3619 1.23938C15.6432 1.52071 15.8012 1.90229 15.8012 2.30016V3.80033C15.2045 3.80033 14.6321 4.03741 14.2101 4.45942C13.7881 4.88142 13.5511 5.45378 13.5511 6.05059C13.5511 6.64739 13.7881 7.21976 14.2101 7.64176C14.6321 8.06377 15.2045 8.30085 15.8012 8.30085V9.80102C15.8012 10.1989 15.6432 10.5805 15.3619 10.8618C15.0805 11.1431 14.699 11.3012 14.3011 11.3012H9.05071M9.05071 0.799988H2.30017C1.90231 0.799988 1.52075 0.958041 1.23942 1.23938C0.958097 1.52071 0.800049 1.90229 0.800049 2.30016V3.80033C1.39683 3.80033 1.96918 4.03741 2.39117 4.45942C2.81316 4.88142 3.05023 5.45378 3.05023 6.05059C3.05023 6.64739 2.81316 7.21976 2.39117 7.64176C1.96918 8.06377 1.39683 8.30085 0.800049 8.30085V9.80102C0.800049 10.1989 0.958097 10.5805 1.23942 10.8618C1.52075 11.1431 1.90231 11.3012 2.30017 11.3012H9.05071M9.05071 9.80102V11.3012M9.05071 5.3005V6.80067" stroke-width="1.6" stroke-linecap="round" stroke="#1C3B2B"/>
        </svg>
    `;

    const iconChevronSvg = `
        <svg class="accordion-chevron transition-transform duration-200" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="0.5" y="0.5" width="23" height="23" fill="#043C2C"/>
            <rect x="0.5" y="0.5" width="23" height="23" stroke="#1C3B2B"/>
            <path d="M16.293 9.29303L12 13.586L7.70697 9.29303L6.29297 10.707L12 16.414L17.707 10.707L16.293 9.29303Z" fill="white"/>
        </svg>
    `;

    const iconEditSvg = `
        <svg width="18" height="18" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M13.475 3.34813L15.592 5.41264M14.836 1.52937L9.109 7.11438C8.81221 7.40191 8.61024 7.76934 8.529 8.16955L8 10.7519L10.648 10.235C11.058 10.1551 11.434 9.95905 11.73 9.67039L17.457 4.08538C17.6291 3.91755 17.7656 3.71831 17.8588 3.49903C17.9519 3.27975 17.9998 3.04472 17.9998 2.80738C17.9998 2.57003 17.9519 2.335 17.8588 2.11572C17.7656 1.89644 17.6291 1.6972 17.457 1.52937C17.2849 1.36154 17.0806 1.22841 16.8557 1.13758C16.6309 1.04675 16.3899 1 16.1465 1C15.9031 1 15.6621 1.04675 15.4373 1.13758C15.2124 1.22841 15.0081 1.36154 14.836 1.52937Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="#748077"/>
            <path d="M16 12.7023V15.6279C16 16.1452 15.7893 16.6413 15.4142 17.0071C15.0391 17.3729 14.5304 17.5784 14 17.5784H3C2.46957 17.5784 1.96086 17.3729 1.58579 17.0071C1.21071 16.6413 1 16.1452 1 15.6279V4.90067C1 4.38339 1.21071 3.88729 1.58579 3.52152C1.96086 3.15575 2.46957 2.95026 3 2.95026H6" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="#748077"/>
        </svg>
    `;

    /**
     * Ambil data langsung dari seluruh input form Tahap 1 di dalam #all-ticket-forms
     */
    window.collectFormStateFromDom = function () {
        const tanggalInput = document.querySelector('[name="tanggal_kunjungan"]');
        const jamRadio = document.querySelector('[name="jam_kunjungan"]:checked');
        const jamInput = jamRadio || document.querySelector('[name="jam_kunjungan"]');

        // Batasi pencarian hanya di dalam #all-ticket-forms
        const scope = document.getElementById('all-ticket-forms') || document;

        const dewasaMap = {};
        scope.querySelectorAll('.ticket-entry-card[data-type="dewasa"] [name^="dewasa["]').forEach((el) => {
            const match = el.name.match(/^dewasa\[(\d+)\]\[([^\]]+)\]/);
            if (!match) return;
            if ((el.type === 'radio' || el.type === 'checkbox') && !el.checked) return;

            const idx = Number(match[1]);
            const key = match[2];
            dewasaMap[idx] = dewasaMap[idx] || {};
            dewasaMap[idx][key] = el.value;
        });

        const anakMap = {};
        scope.querySelectorAll('.ticket-entry-card[data-type="anak"] [name^="anak["]').forEach((el) => {
            const match = el.name.match(/^anak\[(\d+)\]\[([^\]]+)\]/);
            if (!match) return;
            if ((el.type === 'radio' || el.type === 'checkbox') && !el.checked) return;

            const idx = Number(match[1]);
            const key = match[2];
            anakMap[idx] = anakMap[idx] || {};
            anakMap[idx][key] = el.value;
        });

        const dewasa = Object.keys(dewasaMap)
            .sort((a, b) => Number(a) - Number(b))
            .map((k) => dewasaMap[k]);

        const anak = Object.keys(anakMap)
            .sort((a, b) => Number(a) - Number(b))
            .map((k) => anakMap[k]);

        return {
            tanggal_kunjungan: tanggalInput?.value || '',
            jam_kunjungan: jamInput?.value || '',
            dewasa,
            anak,
        };
    };

    window.renderDetailPemesanan = function (state) {
        if (!cardsWrapper) return;
        const data = state || window.collectFormStateFromDom();

        const tanggalFormatted = formatTanggalIndonesia(data.tanggal_kunjungan);
        const jamKunjungan = data.jam_kunjungan || '-';
        const dewasaList = Array.isArray(data.dewasa) ? data.dewasa : [];
        const anakList = Array.isArray(data.anak) ? data.anak : [];

        const htmlCards = [];
        let totalTiket = 0;
        let totalHarga = 0;

        dewasaList.forEach((item, index) => {
            const isUtama = index === 0;
            const hargaItem = hargaDewasa;
            totalTiket += 1;
            totalHarga += hargaItem;

            const labelHeader = `1 | Pengunjung Dewasa ${index + 1}`;
            const agama = item.agama || 'Hindu';
            const wn = item.warga_negara || 'WNI';

            if (isUtama) {
                htmlCards.push(`
                    <div class="visitor-summary-card w-full p-[27px] bg-[#ffffff] border-[1px] border-[#dfe3db] rounded-[12px]"
                         style="box-shadow:0px 4px 20px 0px rgba(28,59,43,0.03)">
                        <button type="button"
                            class="btn-toggle-accordion w-full h-[49px] px-[15px] bg-[#243c30] border-[1px] border-[#d3ddd3] rounded-t-[5px] flex items-center justify-between cursor-pointer">
                            <div class="flex items-center gap-[8px]">
                                <span class="shrink-0">${iconTicketSvg}</span>
                                <span class="font-['Inter'] font-[500] text-[11px] text-[#ffffff]">${escapeHtml(labelHeader)}</span>
                            </div>
                            <div class="flex items-center gap-[16px]">
                                <span class="font-['Inter'] font-[700] text-[13px] text-[#ffffff]">${formatRupiahTitik(hargaItem)}</span>
                                <span class="shrink-0">${iconChevronSvg}</span>
                            </div>
                        </button>

                        <div class="accordion-body w-full px-[36px] py-[22px] border-x-[1px] border-b-[1px] border-[#748077] rounded-b-[5px] flex flex-col gap-[18px]">
                            <div class="flex flex-col gap-[4px]">
                                <span class="font-['Inter'] font-[400] text-[11px] text-[#748077]">Nama Lengkap</span>
                                <span class="font-['Inter'] font-[500] text-[14px] text-[#1c3b2b]">${escapeHtml(item.nama || '-')}</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-[16px]">
                                <div class="flex flex-col gap-[4px]">
                                    <span class="font-['Inter'] font-[400] text-[11px] text-[#748077]">Tanggal kunjungan</span>
                                    <span class="font-['Inter'] font-[500] text-[13px] text-[#1c3b2b]">${escapeHtml(tanggalFormatted)}</span>
                                </div>
                                <div class="flex flex-col gap-[4px]">
                                    <span class="font-['Inter'] font-[400] text-[11px] text-[#748077]">Jam kunjungan</span>
                                    <span class="font-['Inter'] font-[500] text-[13px] text-[#1c3b2b]">${escapeHtml(jamKunjungan)}</span>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-[16px]">
                                <div class="flex flex-col gap-[4px]">
                                    <span class="font-['Inter'] font-[400] text-[11px] text-[#748077]">Jenis Kelamin</span>
                                    <span class="font-['Inter'] font-[500] text-[13px] text-[#1c3b2b]">${escapeHtml(item.kelamin || '-')}</span>
                                </div>
                                <div class="flex flex-col gap-[4px]">
                                    <span class="font-['Inter'] font-[400] text-[11px] text-[#748077]">Umur</span>
                                    <span class="font-['Inter'] font-[500] text-[13px] text-[#1c3b2b]">${escapeHtml(item.umur || '-')}</span>
                                </div>
                                <div class="flex flex-col gap-[4px]">
                                    <span class="font-['Inter'] font-[400] text-[11px] text-[#748077]">Agama</span>
                                    <span class="font-['Inter'] font-[500] text-[13px] text-[#1c3b2b]">${escapeHtml(agama)}</span>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-[16px] items-end">
                                <div class="flex flex-col gap-[4px]">
                                    <span class="font-['Inter'] font-[400] text-[11px] text-[#748077]">Nomor WhatsApp</span>
                                    <span class="font-['Inter'] font-[500] text-[13px] text-[#1c3b2b]">
                                        ${escapeHtml((item.kode_negara ? item.kode_negara + ' ' : '') + (item.whatsapp || '-'))}
                                    </span>
                                </div>
                                <div class="flex flex-col gap-[4px]">
                                    <span class="font-['Inter'] font-[400] text-[11px] text-[#748077]">Email aktif</span>
                                    <span class="font-['Inter'] font-[500] text-[13px] text-[#1c3b2b] break-all">${escapeHtml(item.email || '-')}</span>
                                </div>
                                <div class="flex items-end justify-between gap-2">
                                    <div class="flex flex-col gap-[4px]">
                                        <span class="font-['Inter'] font-[400] text-[11px] text-[#748077]">Warga Negara</span>
                                        <span class="font-['Inter'] font-[500] text-[13px] text-[#1c3b2b]">${escapeHtml(wn)}</span>
                                    </div>
                                    <button type="button" class="btn-edit-visitor p-1 hover:opacity-75 transition cursor-pointer" title="Ubah data pengunjung">
                                        ${iconEditSvg}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `);
            } else {
                htmlCards.push(`
                    <div class="visitor-summary-card w-full p-[27px] bg-[#ffffff] border-[1px] border-[#dfe3db] rounded-[12px]"
                         style="box-shadow:0px 4px 20px 0px rgba(28,59,43,0.03)">
                        <button type="button"
                            class="btn-toggle-accordion w-full h-[49px] px-[15px] bg-[#243c30] border-[1px] border-[#d3ddd3] rounded-t-[5px] flex items-center justify-between cursor-pointer">
                            <div class="flex items-center gap-[8px]">
                                <span class="shrink-0">${iconTicketSvg}</span>
                                <span class="font-['Inter'] font-[500] text-[11px] text-[#ffffff]">${escapeHtml(labelHeader)}</span>
                            </div>
                            <div class="flex items-center gap-[16px]">
                                <span class="font-['Inter'] font-[700] text-[13px] text-[#ffffff]">${formatRupiahTitik(hargaItem)}</span>
                                <span class="shrink-0">${iconChevronSvg}</span>
                            </div>
                        </button>

                        <div class="accordion-body w-full px-[36px] py-[18px] border-x-[1px] border-b-[1px] border-[#748077] rounded-b-[10px] flex flex-col gap-[16px]">
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-[16px] items-center">
                                <div class="flex flex-col gap-[4px]">
                                    <span class="font-['Inter'] font-[400] text-[11px] text-[#748077]">Nama Lengkap</span>
                                    <span class="font-['Inter'] font-[500] text-[14px] text-[#1c3b2b]">${escapeHtml(item.nama || '-')}</span>
                                </div>
                                <div class="flex flex-col gap-[4px]">
                                    <span class="font-['Inter'] font-[400] text-[11px] text-[#748077]">Jenis Kelamin</span>
                                    <span class="font-['Inter'] font-[500] text-[13px] text-[#1c3b2b]">${escapeHtml(item.kelamin || '-')}</span>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex flex-col gap-[4px]">
                                        <span class="font-['Inter'] font-[400] text-[11px] text-[#748077]">Umur</span>
                                        <span class="font-['Inter'] font-[500] text-[13px] text-[#1c3b2b]">${escapeHtml(item.umur || '-')}</span>
                                    </div>
                                    <button type="button" class="btn-edit-visitor p-1 hover:opacity-75 transition cursor-pointer" title="Ubah data pengunjung">
                                        ${iconEditSvg}
                                    </button>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-[16px]">
                                <div class="flex flex-col gap-[4px]">
                                    <span class="font-['Inter'] font-[400] text-[11px] text-[#748077]">Agama</span>
                                    <span class="font-['Inter'] font-[500] text-[14px] text-[#1c3b2b]">${escapeHtml(agama)}</span>
                                </div>
                                <div class="flex flex-col gap-[4px]">
                                    <span class="font-['Inter'] font-[400] text-[11px] text-[#748077]">Warga Negara</span>
                                    <span class="font-['Inter'] font-[500] text-[13px] text-[#1c3b2b]">${escapeHtml(wn)}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                `);
            }
        });

        anakList.forEach((item, index) => {
            totalTiket += 1;
            const labelHeader = `1 | Pengunjung Anak-Anak ${index + 1}`;
            const agama = item.agama || 'Hindu';
            const wn = item.warga_negara || 'WNI';

            htmlCards.push(`
                <div class="visitor-summary-card w-full p-[27px] bg-[#ffffff] border-[1px] border-[#dfe3db] rounded-[12px]"
                     style="box-shadow:0px 4px 20px 0px rgba(28,59,43,0.03)">
                    <button type="button"
                        class="btn-toggle-accordion w-full h-[49px] px-[15px] bg-[#243c30] border-[1px] border-[#d3ddd3] rounded-t-[5px] flex items-center justify-between cursor-pointer">
                        <div class="flex items-center gap-[8px]">
                            <span class="shrink-0">${iconTicketSvg}</span>
                            <span class="font-['Inter'] font-[500] text-[11px] text-[#ffffff]">${escapeHtml(labelHeader)}</span>
                        </div>
                        <div class="flex items-center gap-[16px]">
                            <span class="font-['Inter'] font-[700] text-[13px] text-[#ffffff]">Gratis</span>
                            <span class="shrink-0">${iconChevronSvg}</span>
                        </div>
                    </button>

                    <div class="accordion-body w-full px-[36px] py-[18px] border-x-[1px] border-b-[1px] border-[#748077] rounded-b-[10px] flex flex-col gap-[16px]">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-[16px] items-center">
                            <div class="flex flex-col gap-[4px]">
                                <span class="font-['Inter'] font-[400] text-[11px] text-[#748077]">Nama Lengkap</span>
                                <span class="font-['Inter'] font-[500] text-[14px] text-[#1c3b2b]">${escapeHtml(item.nama || '-')}</span>
                            </div>
                            <div class="flex flex-col gap-[4px]">
                                <span class="font-['Inter'] font-[400] text-[11px] text-[#748077]">Jenis Kelamin</span>
                                <span class="font-['Inter'] font-[500] text-[13px] text-[#1c3b2b]">${escapeHtml(item.kelamin || '-')}</span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex flex-col gap-[4px]">
                                    <span class="font-['Inter'] font-[400] text-[11px] text-[#748077]">Umur</span>
                                    <span class="font-['Inter'] font-[500] text-[13px] text-[#1c3b2b]">${escapeHtml(item.umur ?? '-')}</span>
                                </div>
                                <button type="button" class="btn-edit-visitor p-1 hover:opacity-75 transition cursor-pointer" title="Ubah data pengunjung">
                                    ${iconEditSvg}
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-[16px]">
                            <div class="flex flex-col gap-[4px]">
                                <span class="font-['Inter'] font-[400] text-[11px] text-[#748077]">Agama</span>
                                <span class="font-['Inter'] font-[500] text-[14px] text-[#1c3b2b]">${escapeHtml(agama)}</span>
                            </div>
                            <div class="flex flex-col gap-[4px]">
                                <span class="font-['Inter'] font-[400] text-[11px] text-[#748077]">Warga Negara</span>
                                <span class="font-['Inter'] font-[500] text-[13px] text-[#1c3b2b]">${escapeHtml(wn)}</span>
                            </div>
                        </div>
                    </div>
                </div>
            `);
        });

        cardsWrapper.innerHTML = htmlCards.join('');

        if (totalTiketEl) totalTiketEl.textContent = String(totalTiket);
        if (subtotalEl) subtotalEl.textContent = formatRupiah(totalHarga);
        if (totalBayarEl) totalBayarEl.textContent = formatRupiah(totalHarga);
    };

    // 1. Otomatis render saat pertama kali dimuat
    window.renderDetailPemesanan();

    // 2. Otomatis perbarui ringkasan setiap kali ada perubahan input di form Tahap 1
    document.addEventListener('input', () => window.renderDetailPemesanan());
    document.addEventListener('change', () => window.renderDetailPemesanan());

    // 3. Sinkronisasi langsung dari event booking:step-changed yang dikirim create.js
    document.addEventListener('booking:step-changed', function (e) {
        if (e.detail?.step === 2) {
            window.renderDetailPemesanan({
                tanggal_kunjungan: e.detail.state.date,
                jam_kunjungan: e.detail.state.slot,
                dewasa: e.detail.dewasaEntries,
                anak: e.detail.anakEntries,
            });
        }
    });

    // 4. Otomatis render ulang tepat ketika panel detail-pemesanan-container dimunculkan
    if (container) {
        const observer = new MutationObserver(() => {
            if (!container.classList.contains('hidden')) {
                window.renderDetailPemesanan();
            }
        });
        observer.observe(container, { attributes: true, attributeFilter: ['class', 'style'] });
    }

    // Delegasi Klik Accordion & Tombol Edit
    cardsWrapper?.addEventListener('click', function (e) {
        const toggleBtn = e.target.closest('.btn-toggle-accordion');
        if (toggleBtn) {
            const card = toggleBtn.closest('.visitor-summary-card');
            const body = card?.querySelector('.accordion-body');
            const chevron = toggleBtn.querySelector('.accordion-chevron');

            if (body) {
                const isHidden = body.classList.toggle('hidden');
                toggleBtn.classList.toggle('rounded-b-[5px]', isHidden);
                if (chevron) {
                    chevron.style.transform = isHidden ? 'rotate(-90deg)' : 'rotate(0deg)';
                }
            }
            return;
        }

        const editBtn = e.target.closest('.btn-edit-visitor');
        if (editBtn) {
            btnBack?.click();
        }
    });

    // Button bayar menuju ke Midtrans
    const parentForm = btnBayar?.closest('form');
    const alertBox = document.getElementById('payment-status-alert');
    const csrfToken = document.querySelector('input[name="_token"]')?.value || '';
    const STORAGE_KEY = 'activeMidtransBooking';

    let activeBooking = null;
    try {
        activeBooking = JSON.parse(sessionStorage.getItem(STORAGE_KEY) || 'null');
    } catch {
        activeBooking = null;
    }

    function showPaymentAlert(type, message) {
        if (!alertBox) {
            alert(message);
            return;
        }

        const styles = {
            error: 'bg-red-50 border border-red-300 text-red-700',
            warning: 'bg-amber-50 border border-amber-300 text-amber-800',
            info: 'bg-[#eef2eb] border border-[#dfe3db] text-[#1c3b2b]',
        };

        alertBox.className = `rounded-[8px] px-4 py-3 font-['Inter'] text-[13px] leading-[1.5] ${styles[type] || styles.info}`;
        alertBox.textContent = message;
        alertBox.classList.remove('hidden');
    }

    function resetActiveBooking() {
        sessionStorage.removeItem(STORAGE_KEY);
        activeBooking = null;
        if (btnBayarLabel) btnBayarLabel.textContent = 'Bayar Sekarang';
        if (alertBox) alertBox.classList.add('hidden');
    }

    // Reset sesi pembayaran jika pengguna kembali mengubah data kunjungan
    btnBack?.addEventListener('click', resetActiveBooking);

    function openSnapPopup(booking) {
        if (typeof window.snap === 'undefined') {
            showPaymentAlert('error', 'Midtrans Snap belum termuat. Pastikan tag script snap.js sudah terpasang.');
            return;
        }

        window.snap.pay(booking.snap_token, {
            onSuccess: function () {
                sessionStorage.removeItem(STORAGE_KEY);
                window.location.href = `/pesan-tiket/sukses/${booking.kode_booking}`;
            },
            onPending: function () {
                activeBooking = { ...booking, forceNew: true };
                sessionStorage.setItem(STORAGE_KEY, JSON.stringify(activeBooking));
                if (btnBayarLabel) btnBayarLabel.textContent = 'Pilih Metode Pembayaran Lain';
                showPaymentAlert(
                    'warning',
                    'Pembayaran masih menunggu konfirmasi. Anda bisa memilih metode pembayaran lain lewat tombol di bawah.'
                );
            },
            onError: async function (result) {
                activeBooking = { ...booking, forceNew: true };
                sessionStorage.setItem(STORAGE_KEY, JSON.stringify(activeBooking));
                if (btnBayarLabel) btnBayarLabel.textContent = 'Coba Bayar Lagi / Ganti Metode';
                showPaymentAlert(
                    'error',
                    'Pembayaran gagal diproses. Silakan pilih metode pembayaran lain untuk mencoba kembali.'
                );

                try {
                    await fetch(`/pesan-tiket/${booking.kode_booking}/catat-gagal`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({
                            order_id_midtrans: booking.order_id_midtrans,
                            reason: result?.status_message || 'Pembayaran gagal di jendela Midtrans Snap',
                        }),
                    });
                } catch (err) {
                    console.error('Gagal mencatat status gagal:', err);
                }
            },
            onClose: function () {
                activeBooking = { ...booking, forceNew: true };
                sessionStorage.setItem(STORAGE_KEY, JSON.stringify(activeBooking));
                if (btnBayarLabel) btnBayarLabel.textContent = 'Bayar Sekarang / Pilih Metode';
                showPaymentAlert(
                    'info',
                    'Jendela pembayaran ditutup sebelum selesai. Klik tombol bayar untuk melanjutkan atau memilih metode pembayaran lain.'
                );
            },
        });
    }

    parentForm?.addEventListener('submit', async function (e) {
        e.preventDefault();
        if (btnBayar) btnBayar.disabled = true;
        if (btnBayarLabel) btnBayarLabel.textContent = 'Memproses Pembayaran...';

        try {
            let response;

            if (activeBooking?.kode_booking) {
                // Bayar ulang pada pesanan yang sama (tidak membuat baris pemesanan ganda)
                response = await fetch(`/pesan-tiket/${activeBooking.kode_booking}/bayar-ulang`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ force_new: activeBooking.forceNew ?? true }),
                });
            } else {
                // Pemesanan pertama: simpan ke TiketController@store
                const formData = new FormData(parentForm);
                response = await fetch(parentForm.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                });
            }

            const data = await response.json();

            if (data.already_paid && data.redirect_url) {
                sessionStorage.removeItem(STORAGE_KEY);
                window.location.href = data.redirect_url;
                return;
            }

            if (!response.ok || !data.snap_token) {
                showPaymentAlert('error', data.message || 'Gagal menyiapkan pembayaran. Periksa kembali data Anda.');
                if (btnBayarLabel) btnBayarLabel.textContent = 'Bayar Sekarang';
                return;
            }

            activeBooking = {
                kode_booking: data.kode_booking,
                order_id_midtrans: data.order_id_midtrans,
                snap_token: data.snap_token,
                forceNew: false,
            };
            sessionStorage.setItem(STORAGE_KEY, JSON.stringify(activeBooking));

            openSnapPopup(activeBooking);
        } catch (error) {
            console.error(error);
            showPaymentAlert('error', 'Terjadi kesalahan koneksi ke server.');
            if (btnBayarLabel) btnBayarLabel.textContent = 'Bayar Sekarang';
        } finally {
            if (btnBayar) btnBayar.disabled = false;
        }
    });
});