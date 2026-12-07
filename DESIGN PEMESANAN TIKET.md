# Design System & UI Specification (`DESIGN.md`)
## Halaman Pemesanan Tiket — Wisata Tadah Uwuk

### 1. Arah Visual & Suasana
* **Nuansa:** Tenang, sakral, alami, bersih, dan terstruktur—menghadirkan ketenangan air suci, batu alam, dan tradisi penglukatan Bali tanpa elemen visual yang ramai.
* **Tata Letak Utama:**
  * **Top Bar / Header:** Bar navigasi atas dengan brand `Tadah Uwuk` di kiri, menu navigasi (`Beranda`, `Informasi`, `Panduan`, `Agenda`, `Kontak`), tombol aksi `Pesan tiket ->`, dan ikon profil/pengguna di kanan.
  * **Kontainer Konten:** Berada di atas latar permukaan lembut `#DFE3DB`, diawali judul `Pemesanan Tiket` dan subjudul *"Awali perjalanan menuju ketenangan. Pilih waktu dan lengkapi data kunjungan Anda."*
  * **Grid Konten (Desktop 2 Kolom):**
    * **Kolom Kiri (~60–65% lebar):** Dua kartu form berbingkai halus (`Waktu Kunjungan` di atas, `Data Pemesan` di bawah) dengan sudut membulat (`rounded-xl` / `rounded-2xl`).
    * **Kolom Kanan (~35–40% lebar):** Kartu foto vertikal berbingkai membulat dengan blok informasi di bagian bawah (`AIR SUCI · ALAM · TRADISI`, `Penglukatan Tadah Uwuk`, `Bangli, Bali - Indonesia`), diikuti tombol aksi **`Lanjut ▶`** rata kanan di bawah kartu.

### 2. Palet Warna (`Selection colors` — 100%)
| Token / Peran | Nilai Hex | Opacity | Penggunaan pada Desain |
| :--- | :--- | :--- | :--- |
| **Pure White (`Surface`)** | `#FFFFFF` | 100% | Latar belakang kartu `Waktu Kunjungan`, kartu `Data Pemesan`, kolom input, dan teks terang pada elemen gelap |
| **Sage Slate (`Muted Accent`)** | `#748077` | 100% | Teks pendukung, label sekunder, ikon/garis batas abu-abu kehijauan lembut, atau slot waktu non-aktif |
| **Deep Pine Green (`Primary`)** | `#1C3B2B` | 100% | Warna utama bernuansa alam/penglukatan (header/aksen utama, status terpilih, atau tombol aksi utama) |
| **Soft Sage Cream (`Tint / Background`)** | `#DFE3DB` | 100% | Latar permukaan lembut kehijauan/krem pucat agar kontras nyaman dengan `#FFFFFF` dan `#1C3B2B` |

*(Catatan: Untuk aksen tombol `Pesan tiket ->` di navbar yang sudah ada di beranda/top bar, pertahankan gaya tombol yang selaras dengan navigasi proyek atau sesuaikan dengan palet `#1C3B2B` / `#DFE3DB` sesuai kesepakatan tim).*

### 3. Tipografi
* **Judul Halaman (`Pemesanan Tiket`):** Font serif/editorial berwibawa, ukuran besar (`text-3xl`–`text-4xl`), warna gelap tegas (`#1C3B2B`).
* **Judul Kartu (`Waktu Kunjungan`, `Data Pemesan`):** Font serif atau semi-bold jelas, ukuran sedang-besar (`text-lg`–`text-xl`).
* **Label & Deskripsi Pendukung:** Font sans-serif bersih (`Inter` / `Plus Jakarta Sans` / bawaan proyek), ukuran kecil-menengah (`text-xs`–`text-sm`), menggunakan `#748077` untuk hierarki sekunder yang lembut.
* **Slot Jam & Tombol:**
  * Slot jam: `08.00 - 09.00`, `09.00 - 10.00` (aktif dengan ikon centang `✓` dan teks `#FFFFFF` di atas `#1C3B2B`), `10.00 - 11.00`, `11.00 - 12.00`.
  * Keterangan pojok kanan slot: `Waktu setempat · WITA` (`text-xs`).
  * Tombol utama kanan bawah: `Lanjut ▶` dengan teks `#FFFFFF` di atas `#1C3B2B`.

### 4. Komponen & Spesifikasi Detail
1. **Navbar Atas:**
   * Menampilkan brand `Tadah Uwuk`, menu `Beranda`, `Informasi`, `Panduan`, `Agenda`, `Kontak`, tombol `Pesan tiket ->`, dan ikon profil/akun di sisi kanan.
2. **Kartu `Waktu Kunjungan`:**
   * Label `Tanggal Kunjungan` di atas input penuh dengan nilai contoh `Kamis, 12 November 2026` dan ikon kalender di sisi kanan.
   * Label `Jam Kunjungan` di kiri dan `Waktu setempat · WITA` di kanan, diikuti deretan tombol slot jam sejajar secara horizontal (responsif wrap di layar sempit).
3. **Kartu `Data Pemesan`:**
   * Sub-teks *"Informasi kontak untuk menerima e-ticket dan kabar kunjungan."*
   * Baris 1: `Nama Lengkap` (full width, contoh placeholder `Astri Paramita`).
   * Baris 2 (2 kolom sejajar): `Nomor WhatsApp` dengan prefiks `+62` di kiri dan nomor `812 3456 7890`, serta `Email Aktif` (`paramita@gmail.com`).
4. **Kartu Visual `Penglukatan Tadah Uwuk`:**
   * Foto suasana pancuran/penglukatan dengan sudut membulat (`rounded-2xl`), bagian bawah menampilkan informasi `AIR SUCI · ALAM · TRADISI`, `Penglukatan Tadah Uwuk`, dan `Bangli, Bali - Indonesia`.
   * Di bawah kartu sejajar kanan: tombol `Lanjut ▶` (`rounded-lg`, latar `#1C3B2B`, teks `#FFFFFF`).
```[cite: 6, 7]

---

