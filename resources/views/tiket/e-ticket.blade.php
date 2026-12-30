<!DOCTYPE html>
<html lang="id" dir="ltr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pembayaran Berhasil dan E-Ticket</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:wght@400&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;700&family=Young+Serif:wght@400&display=swap" rel="stylesheet">
  @vite(['resources/js/e-ticket.js'])
  <style>
    body { margin: 0; background-color: #f7f5f0; }
    @media print {
      body { background-color: #ffffff !important; }
      .no-print { display: none !important; }
      .eticket-item {
        break-inside: avoid;
        page-break-inside: avoid;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }
    }
  </style>
</head>
<body>
  <!-- HEADER DARI resources/views/components/header.blade.php -->
  <div class="no-print w-full">
    <x-header />
  </div>

  @php
    // Variabel $kodeBooking & $tikets dikirim langsung oleh TiketController@showETicket
    $daftarTiket = $tikets ?? [];
    $kodeUtama = $kodeBooking ?? '-';
  @endphp

  <div data-name="Pembayaran Berhasil dan E-Ticket" class="relative w-[1440px] max-w-full mx-auto min-h-screen pb-[80px] flex flex-col justify-start items-start bg-[#f7f5f0] overflow-x-hidden">
    <!-- JUDUL DAN PROGRES -->
    <div data-name="Judul dan progres" class="relative self-stretch min-w-0 h-[141px] overflow-hidden">
      <div data-name="Pengantar" class="absolute left-[120px] top-[50px] w-[1200px] h-[79px] overflow-hidden">
        <div data-name="Judul halaman" class="absolute left-[0px] top-[0px] w-[950px] h-[79px] flex flex-col justify-start items-start gap-[7px] overflow-hidden">
          <p data-name="Judul" class="self-stretch min-w-0 font-['Instrument_Serif'] font-[400] text-[46px] text-[#1c3b2b] leading-[1.1] text-left">Pembayaran berhasil. E-ticket Anda siap.</p>
          <p data-name="Deskripsi" class="self-stretch min-w-0 font-['Inter'] font-[400] text-[13px] text-[#748077] leading-[1.6] text-left">Terima kasih, Simpan tiket Anda dan nikmati perjalanan menuju ketenangan di Tadah Uwuk.</p>
        </div>
      </div>
    </div>

    <!-- TIKET DAN INFORMASI KUNJUNGAN -->
    <div data-name="Tiket dan informasi kunjungan" class="relative self-stretch min-w-0 px-[120px] flex flex-col gap-[20px]">

      <!-- KONFIRMASI BERHASIL -->
      <div data-name="Konfirmasi berhasil" class="relative w-[1200px] min-h-[96px] bg-[#eef2eb] rounded-[10px] overflow-hidden">
        <div data-name="Penanda berhasil" class="absolute left-[24px] top-[26px] w-[44px] h-[44px] [&>svg]:block">
          <svg width="44" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect width="44" height="44" rx="22" fill="#1C3B2B"/>
            <path d="M29.3327 16.5L19.2504 26.5826L14.6675 21.9996" stroke-linecap="round" stroke="white"/>
          </svg>
        </div>
        <div data-name="Status pembayaran" class="absolute left-[84px] top-[24px] w-[852px] flex flex-col justify-start items-start gap-[6px]">
          <span data-name="Judul" class="whitespace-nowrap font-['Inter'] font-[600] text-[14px] text-[#1c3b2b] text-left">Pembayaran terverifikasi · Kode Booking {{ $kodeUtama }}</span>
        </div>
        <div data-name="Unduh semua tiket" class="no-print absolute left-[952px] top-[23px] w-[224px] h-[50px] flex flex-col justify-start items-start overflow-hidden">
          <button type="button" id="btn-unduh-eticket" data-name="Tombol tindakan" class="relative self-stretch min-w-0 h-[50px] flex flex-row justify-center items-center gap-[10px] bg-[#1c3b2b] hover:bg-[#243c30] border-[1px] border-[#1c3b2b] rounded-[6px] overflow-hidden transition cursor-pointer">
            <div data-name="download" class="w-[17px] shrink-0 h-[17px] [&>svg]:block">
              <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M8.5 10.625V2.125M12.0417 7.08333L8.5 10.625L4.95833 7.08333M14.875 10.625V13.4583C14.875 13.8341 14.7257 14.1944 14.4601 14.4601C14.1944 14.7257 13.8341 14.875 13.4583 14.875H3.54167C3.16594 14.875 2.80561 14.7257 2.53993 14.4601C2.27426 14.1944 2.125 13.8341 2.125 13.4583V10.625" stroke-linecap="round" stroke="white"/>
              </svg>
            </div>
            <span data-name="Label" class="whitespace-nowrap font-['Inter'] font-[500] text-[13px] text-[#ffffff] text-left">Unduh e-ticket</span>
          </button>
        </div>
        <p data-name="Keterangan" class="absolute left-[84px] top-[48px] w-[852px] font-['Inter'] font-[400] text-[13.5px] text-[#1c3b2b] leading-[1.45] text-left">
          Satu kode booking berlaku untuk seluruh pengunjung dalam pemesanan ini dan satu kali verifikasi masuk. Tunjukkan kode kepada petugas.
        </p>
      </div>

      <!-- CATATAN KUNJUNGAN -->
      <div data-name="Catatan kunjungan" class="relative w-[1200px] h-[70px] bg-[#f5f0e5] rounded-[6px] overflow-hidden">
        <div data-name="clock-3" class="absolute left-[18px] top-[18px] w-[18px] h-[18px] [&>svg]:block">
          <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M9.00011 4.49963V8.99999H12.0004M16.5007 8.99999C16.5007 13.1425 13.1426 16.5006 9.00011 16.5006C4.85764 16.5006 1.49951 13.1425 1.49951 8.99999C1.49951 4.85752 4.85764 1.49939 9.00011 1.49939C13.1426 1.49939 16.5007 4.85752 16.5007 8.99999Z" stroke-linecap="round" stroke="#896B30"/>
          </svg>
        </div>
        <div data-name="Pesan" class="absolute left-[48px] top-[18px] w-[1134px] h-[42px] flex flex-col justify-start items-start gap-[5px] overflow-hidden">
          <p data-name="Judul" class="self-stretch min-w-0 font-['Inter'] font-[600] text-[12px] text-[#1c3b2b] leading-[1.5] text-left">Mohon datang 30 menit lebih awal</p>
          <p data-name="Penjelasan" class="self-stretch min-w-0 font-['Inter'] font-[700] text-[11px] text-[#748077] leading-[1.7] text-left">Tiba lebih awal untuk registrasi dan persiapan. Siapkan e-ticket di ponsel, kenakan pakaian sopan, dan ikuti arahan petugas penglukatan.</p>
        </div>
      </div>

      <!-- DAFTAR E-TICKET DARI CONTROLLER ($tikets) -->
      <div id="eticket-cards-wrapper"
           class="flex flex-col gap-[20px]"
           data-has-server-data="1"
           data-default-kode="{{ $kodeUtama }}">
        @forelse ($daftarTiket as $tiket)
          <div class="eticket-item relative w-[1200px] h-[307px]">
            <div data-name="Bundel e-ticket" class="absolute left-[0px] top-[0px] w-[1200px] h-[307px] bg-[#ffffff] border-[2px] border-[#243c30] rounded-[10px] overflow-hidden">
              <!-- FOTO SISI KANAN E-TICKET -->
              <img data-name="image 1" crossorigin="anonymous" class="absolute left-[575px] top-[-31px] w-[681px] h-[365px] object-cover" src="{{ asset('images/eticket.jpg') }}" alt="Pengelukatan Tadah Uwuk"/>

              <!-- PANEL HIJAU GELAP SISI KIRI -->
              <div data-name="Rectangle 6" class="absolute left-[-2px] top-[-2px] w-[577px] h-[307px] bg-[#173b31]" style="box-shadow:0px 16px 35px 0px rgba(0,0,0,0.1),0px 64px 64px 0px rgba(0,0,0,0.09),0px 143px 86px 0px rgba(0,0,0,0.05),0px 254px 102px 0px rgba(0,0,0,0.01),0px 397px 111px 0px rgba(0,0,0,0)"></div>

              <div data-name="Group 33" class="absolute left-[12px] top-[7px] w-[1158px] h-[280px]">
                <!-- LOGO & NAMA TEMPAT -->
                <div data-name="Button" class="absolute left-[2px] top-[18px] h-[44px] flex flex-row justify-start items-center gap-[2px]">
                  <img data-name="Logo Tadah Uwuk" crossorigin="anonymous" class="w-[44px] h-[44px] shrink-0 object-contain" src="{{ asset('images/logo-putih.png') }}" alt="Logo Tadah Uwuk"/>
                  <div data-name="Text" class="relative flex flex-col justify-start items-start">
                    <span data-name="Tadah Uwuk" class="whitespace-nowrap font-['Young_Serif'] font-[400] text-[16px] text-[#ffffff] tracking-[0.32px] leading-[16.2px] text-left">Tadah Uwuk</span>
                  </div>
                </div>

                <!-- LABEL DOKUMEN & TOTAL PENGUNJUNG -->
                <div data-name="Jenis dokumen" class="absolute right-[608px] top-[26px] w-[340px] flex flex-col items-end gap-[5px]">
                  <span class="font-['Inter'] font-[400] text-[13px] text-[#d3ddd3] tracking-[1.7px] leading-normal uppercase text-right">
                    {{ $tiket['jenis_label'] }}
                  </span>
                  @if (!empty($tiket['total_pengunjung']))
                    <span class="font-['Inter'] font-[400] text-[12px] text-[#f5f0e5]/90 leading-tight text-right whitespace-nowrap">
                      {{ $tiket['total_pengunjung'] }}
                    </span>
                  @endif
                </div>

                <!-- KODE UNIK TIKET -->
                <p data-name="Kode unik tiket" class="absolute left-[14px] top-[88px] w-[535px] font-['IBM_Plex_Mono'] font-[700] text-[34px] text-[#f5f0e5] leading-[1.1] text-left">
                  {{ $tiket['kode_tiket'] }}
                </p>

                <!-- NAMA PENGUNJUNG -->
                <p data-name="Nama e-tiket" class="absolute left-[14px] top-[156px] w-[541px] font-['Inter'] font-[400] text-[24px] text-[#f5f0e5] leading-[1.5] pb-[4px] text-left whitespace-nowrap">
                  {{ $tiket['nama_pengunjung'] }}
                </p>

                <!-- JADWAL KUNJUNGAN -->
                <div data-name="Jadwal dan jumlah" class="absolute left-[14px] top-[210px] w-[1144px] flex flex-row justify-between items-start">
                  <div data-name="Jadwal" class="relative flex flex-col justify-start items-start gap-[6px]">
                    <span data-name="Tanggal kunjungan" class="whitespace-nowrap font-['Inter'] font-[400] text-[13px] text-[#f7f5f0] leading-[1.35] text-left">
                      {{ $tiket['tanggal_kunjungan'] }}
                    </span>
                    <span data-name="Sesi kunjungan" class="whitespace-nowrap font-['Inter'] font-[400] text-[11px] text-[#d3ddd3] leading-[1.35] text-left">
                      {{ $tiket['sesi_kunjungan'] }}
                    </span>
                  </div>
                </div>
              </div>
            </div>

            <!-- GARIS PUTUS-PUTUS PEMISAH -->
            <div data-name="Line 3" class="absolute left-[577px] top-[0px] w-[2px] h-[307px] [&>svg]:block">
              <svg width="2" height="307" viewBox="0 0 2 307" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1 -5.67169e-10L1 0.996753M1 307L1 306.003M1 2.99026L1 4.98377M1 6.97727L1 8.97078M1 10.9643L1 12.9578M1 14.9513L1 16.9448M1 18.9383L1 20.9318M1 22.9253L1 24.9188M1 26.9123L1 28.9058M1 30.8994L1 32.8929M1 34.8864L1 36.8799M1 38.8734L1 40.8669M1 42.8604L1 44.8539M1 46.8474L1 48.8409M1 50.8344L1 52.8279M1 54.8214L1 56.815M1 58.8085L1 60.802M1 62.7955L1 64.789M1 66.7825L1 68.776M1 70.7695L1 72.763M1 74.7565L1 76.75M1 78.7435L1 80.737M1 82.7305L1 84.7241M1 86.7176L1 88.7111M1 90.7046L1 92.6981M1 94.6916L1 96.6851M1 98.6786L1 100.672M1 102.666L1 104.659M1 106.653L1 108.646M1 110.64L1 112.633M1 114.627L1 116.62M1 118.614L1 120.607M1 122.601L1 124.594M1 126.588L1 128.581M1 130.575L1 132.568M1 134.562L1 136.555M1 138.549L1 140.542M1 142.536L1 144.529M1 146.523L1 148.516M1 150.51L1 152.503M1 154.497L1 156.49M1 158.484L1 160.477M1 162.471L1 164.464M1 166.458L1 168.451M1 170.445L1 172.438M1 174.432L1 176.425M1 178.419L1 180.412M1 182.406L1 184.399M1 186.393L1 188.386M1 190.38L1 192.373M1 194.367L1 196.36M1 198.354L1 200.347M1 202.341L1 204.334M1 206.328L1 208.321M1 210.315L1 212.308M1 214.302L1 216.295M1 218.289L1 220.282M1 222.276L1 224.269M1 226.263L1 228.256M1 230.25L1 232.243M1 234.237L1 236.23M1 238.224L1 240.217M1 242.211L1 244.204M1 246.198L1 248.191M1 250.185L1 252.178M1 254.172L1 256.165M1 258.159L1 260.152M1 262.146L1 264.139M1 266.133L1 268.126M1 270.12L1 272.113M1 274.107L1 276.1M1 278.094L1 280.087M1 282.081L1 284.074M1 286.068L1 288.061M1 290.055L1 292.048M1 294.042L1 296.035M1 298.029L1 300.022M1 302.016L1 304.009" stroke-width="2" stroke="white"/>
              </svg>
            </div>
          </div>
        @empty
          <div class="w-[1200px] py-[40px] px-[24px] bg-[#ffffff] border-[2px] border-dashed border-[#243c30]/30 rounded-[10px] text-center">
            <p class="font-['Inter'] font-[500] text-[14px] text-[#1c3b2b]">
              Data e-ticket tidak ditemukan. Silakan lakukan pemesanan tiket terlebih dahulu.
            </p>
          </div>
        @endforelse
      </div>

    </div>
  </div>
</body>
</html>