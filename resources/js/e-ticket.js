import html2canvas from 'html2canvas';

document.addEventListener('DOMContentLoaded', function () {
    const btnUnduh = document.getElementById('btn-unduh-eticket');
    const wrapper = document.getElementById('eticket-cards-wrapper');

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    btnUnduh?.addEventListener('click', async function () {
        const cards = wrapper?.querySelectorAll('.eticket-item') || [];
        if (!cards.length) {
            alert('Kartu e-ticket belum tersedia.');
            return;
        }

        const originalText = btnUnduh.textContent;
        const kodeTiket = wrapper.dataset.defaultKode || 'Tadah-Uwuk';

        btnUnduh.disabled = true;
        btnUnduh.textContent = 'Menyiapkan...';

        try {
            for (let i = 0; i < cards.length; i++) {
                const canvas = await html2canvas(cards[i], {
                    scale: 2,
                    useCORS: true,
                    backgroundColor: null,
                    scrollX: 0,
                    scrollY: 0,
                });

                const link = document.createElement('a');
                const suffix = cards.length > 1 ? `-${i + 1}` : '';
                link.download = `E-Ticket-${kodeTiket}${suffix}.png`;
                link.href = canvas.toDataURL('image/png');
                link.click();
            }
        } catch (err) {
            console.error('Gagal mengunduh e-ticket:', err);
            alert('Gagal mengunduh e-ticket. Silakan coba lagi.');
        } finally {
            btnUnduh.disabled = false;
            btnUnduh.textContent = originalText;
        }
    });

    window.renderEticketCards = function (data) {
        if (!wrapper || !data) return;

        const kodeTiket = data.kode_tiket || wrapper.dataset.defaultKode || '-';
        const tanggal = data.tanggal_kunjungan || wrapper.dataset.defaultTanggal || '-';
        const sesi = data.sesi_kunjungan || data.jam_kunjungan || wrapper.dataset.defaultSesi || '-';
        const waktuDatang = data.waktu_datang || wrapper.dataset.defaultDatang || '-';
        const photoUrl = wrapper.dataset.photoUrl || '/images/etiketgambar.jpg';
        const logoUrl = wrapper.dataset.logoUrl || '/images/logo-putih.png';

        const pengunjungList = Array.isArray(data.pengunjung) ? data.pengunjung : [];
        if (!pengunjungList.length) return;

        const dashedLineSvg = `
            <svg width="2" height="307" viewBox="0 0 2 307" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1 -5.67169e-10L1 0.996753M1 307L1 306.003M1 2.99026L1 4.98377M1 6.97727L1 8.97078M1 10.9643L1 12.9578M1 14.9513L1 16.9448M1 18.9383L1 20.9318M1 22.9253L1 24.9188M1 26.9123L1 28.9058M1 30.8994L1 32.8929M1 34.8864L1 36.8799M1 38.8734L1 40.8669M1 42.8604L1 44.8539M1 46.8474L1 48.8409M1 50.8344L1 52.8279M1 54.8214L1 56.815M1 58.8085L1 60.802M1 62.7955L1 64.789M1 66.7825L1 68.776M1 70.7695L1 72.763M1 74.7565L1 76.75M1 78.7435L1 80.737M1 82.7305L1 84.7241M1 86.7176L1 88.7111M1 90.7046L1 92.6981M1 94.6916L1 96.6851M1 98.6786L1 100.672M1 102.666L1 104.659M1 106.653L1 108.646M1 110.64L1 112.633M1 114.627L1 116.62M1 118.614L1 120.607M1 122.601L1 124.594M1 126.588L1 128.581M1 130.575L1 132.568M1 134.562L1 136.555M1 138.549L1 140.542M1 142.536L1 144.529M1 146.523L1 148.516M1 150.51L1 152.503M1 154.497L1 156.49M1 158.484L1 160.477M1 162.471L1 164.464M1 166.458L1 168.451M1 170.445L1 172.438M1 174.432L1 176.425M1 178.419L1 180.412M1 182.406L1 184.399M1 186.393L1 188.386M1 190.38L1 192.373M1 194.367L1 196.36M1 198.354L1 200.347M1 202.341L1 204.334M1 206.328L1 208.321M1 210.315L1 212.308M1 214.302L1 216.295M1 218.289L1 220.282M1 222.276L1 224.269M1 226.263L1 228.256M1 230.25L1 232.243M1 234.237L1 236.23M1 238.224L1 240.217M1 242.211L1 244.204M1 246.198L1 248.191M1 250.185L1 252.178M1 254.172L1 256.165M1 258.159L1 260.152M1 262.146L1 264.139M1 266.133L1 268.126M1 270.12L1 272.113M1 274.107L1 276.1M1 278.094L1 280.087M1 282.081L1 284.074M1 286.068L1 288.061M1 290.055L1 292.048M1 294.042L1 296.035M1 298.029L1 300.022M1 302.016L1 304.009" stroke-width="2" stroke="white"/>
            </svg>
        `;

        wrapper.innerHTML = pengunjungList
            .map((item) => {
                const nama = typeof item === 'string' ? item : (item.nama_lengkap || item.nama || '-');
                const kategori = typeof item === 'string' ? 'PENGUNJUNG' : (item.kategori || item.jenis_tiket || 'PENGUNJUNG');

                return `
                    <div class="eticket-item relative w-[1200px] h-[307px]">
                        <div data-name="Bundel e-ticket" class="absolute left-[0px] top-[0px] w-[1200px] h-[307px] bg-[#ffffff] border-[2px] border-[#243c30] rounded-[10px] overflow-hidden">
                            <img data-name="image 1" crossorigin="anonymous" class="absolute left-[575px] top-[-31px] w-[681px] h-[365px] object-cover" src="${escapeHtml(photoUrl)}" alt="Pengelukatan Tadah Uwuk"/>
                            <div data-name="Rectangle 6" class="absolute left-[-2px] top-[-2px] w-[577px] h-[307px] bg-[#173b31]" style="box-shadow:0px 16px 35px 0px rgba(0,0,0,0.1),0px 64px 64px 0px rgba(0,0,0,0.09),0px 143px 86px 0px rgba(0,0,0,0.05),0px 254px 102px 0px rgba(0,0,0,0.01),0px 397px 111px 0px rgba(0,0,0,0)"></div>
                            <div data-name="Group 33" class="absolute left-[12px] top-[7px] w-[1158px] h-[280px]">
                                <div data-name="Button" class="absolute left-[2px] top-[18px] h-[44px] flex flex-row justify-start items-center gap-[2px]">
                                    <img data-name="Logo Tadah Uwuk" crossorigin="anonymous" class="w-[44px] h-[44px] shrink-0 object-contain" src="${escapeHtml(logoUrl)}" alt="Logo Tadah Uwuk"/>
                                    <div data-name="Text" class="relative flex flex-col justify-start items-start">
                                        <span data-name="Tadah Uwuk" class="whitespace-nowrap font-['Young_Serif'] font-[400] text-[16px] text-[#ffffff] tracking-[0.32px] leading-[16.2px] text-left">Tadah Uwuk</span>
                                    </div>
                                </div>
                                <span data-name="Jenis dokumen" class="absolute left-[295px] top-[31px] w-[255px] font-['Inter'] font-[400] text-[13px] text-[#d3ddd3] tracking-[1.7px] leading-normal pb-[2px] uppercase text-right">
                                    E-TICKET ${escapeHtml(kategori)}
                                </span>
                                <p data-name="Kode unik tiket" class="absolute left-[14px] top-[88px] w-[535px] font-['IBM_Plex_Mono'] font-[700] text-[34px] text-[#f5f0e5] leading-[1.1] text-left">${escapeHtml(kodeTiket)}</p>
                                <p data-name="Nama e-tiket" class="absolute left-[14px] top-[156px] w-[541px] font-['Inter'] font-[400] text-[24px] text-[#f5f0e5] leading-[1.5] pb-[4px] text-left whitespace-nowrap">${escapeHtml(nama)}</p>
                                <div data-name="Jadwal dan jumlah" class="absolute left-[14px] top-[210px] w-[1144px] flex flex-row justify-between items-start">
                                    <div data-name="Jadwal" class="relative flex flex-col justify-start items-start gap-[6px]">
                                        <span data-name="Tanggal kunjungan" class="whitespace-nowrap font-['Inter'] font-[400] text-[13px] text-[#f7f5f0] leading-[1.35] text-left">${escapeHtml(tanggal)}</span>
                                        <span data-name="Sesi kunjungan" class="whitespace-nowrap font-['Inter'] font-[400] text-[11px] text-[#d3ddd3] leading-[1.35] text-left">${escapeHtml(sesi)} · Datang pukul ${escapeHtml(waktuDatang)}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div data-name="Line 3" class="absolute left-[577px] top-[0px] w-[2px] h-[307px] [&>svg]:block">
                            ${dashedLineSvg}
                        </div>
                    </div>
                `;
            })
            .join('');
    };

    if (wrapper && wrapper.dataset.hasServerData !== '1') {
        const saved = sessionStorage.getItem('dataPemesananTiket') || localStorage.getItem('dataPemesananTiket');
        if (saved) {
            try {
                window.renderEticketCards(JSON.parse(saved));
            } catch (e) {
                console.error('Gagal membaca data pemesanan tiket:', e);
            }
        }
    }
});