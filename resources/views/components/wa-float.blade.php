@php
    $nomor = '6285739105737'; // ganti: awali 62, tanpa 0 dan tanpa +
    $pesan = urlencode('Halo, saya ingin bertanya tentang tiket Tadahuwuk.');
@endphp

<a href="https://wa.me/{{ $nomor }}?text={{ $pesan }}"
   target="_blank" rel="noopener noreferrer"
   aria-label="Chat WhatsApp"
   class="fixed bottom-6 right-6 z-50 flex h-14 w-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-lg transition hover:scale-110">
    <x-fab-whatsapp class="h-8 w-8" />
</a>