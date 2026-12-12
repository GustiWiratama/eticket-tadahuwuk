@php
    $nomor = '6281234567890'; // awali 62, tanpa 0 dan tanpa +
    $pesan = urlencode('Halo, saya ingin bertanya tentang tiket Tadahuwuk.');
@endphp

<a id="wa-float"
   href="https://wa.me/{{ $nomor }}?text={{ $pesan }}"
   target="_blank" rel="noopener noreferrer"
   aria-label="Chat WhatsApp"
   class="fixed bottom-6 right-6 z-[9999] flex h-14 w-14 touch-none select-none items-center justify-center rounded-full bg-[#25D366] text-white shadow-lg">
    <x-fab-whatsapp class="pointer-events-none h-8 w-8" />
</a>

<script>
(function () {
  const el = document.getElementById('wa-float');
  if (!el) return;
  const KEY = 'wa-float-pos';
  let startX, startY, originX, originY, moved = false, dragging = false;

  function place(x, y) {
    x = Math.min(Math.max(0, x), window.innerWidth - el.offsetWidth);
    y = Math.min(Math.max(0, y), window.innerHeight - el.offsetHeight);
    el.style.left = x + 'px';
    el.style.top = y + 'px';
    el.style.right = 'auto';
    el.style.bottom = 'auto';
  }

  // pulihkan posisi terakhir
  try {
    const s = JSON.parse(sessionStorage.getItem(KEY));
    if (s) place(s.x, s.y);
  } catch (e) {}

  el.addEventListener('pointerdown', e => {
    dragging = true; moved = false;
    const r = el.getBoundingClientRect();
    startX = e.clientX; startY = e.clientY;
    originX = r.left; originY = r.top;
    el.setPointerCapture(e.pointerId);
  });

  el.addEventListener('pointermove', e => {
    if (!dragging) return;
    const dx = e.clientX - startX, dy = e.clientY - startY;
    if (!moved && Math.hypot(dx, dy) < 5) return; // geser kecil dianggap klik
    moved = true;
    place(originX + dx, originY + dy);
  });

  el.addEventListener('pointerup', () => {
    dragging = false;
    if (moved) {
      const r = el.getBoundingClientRect();
      try { sessionStorage.setItem(KEY, JSON.stringify({ x: r.left, y: r.top })); } catch (e) {}
    }
  });

  // kalau habis digeser, jangan buka WhatsApp
  el.addEventListener('click', e => {
    if (moved) { e.preventDefault(); moved = false; }
  });
  el.addEventListener('dragstart', e => e.preventDefault());

  // jaga tombol tetap di dalam layar saat ukuran jendela berubah
  window.addEventListener('resize', () => {
    const r = el.getBoundingClientRect();
    place(r.left, r.top);
  });
})();
</script>