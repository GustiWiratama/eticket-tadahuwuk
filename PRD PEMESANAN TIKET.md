# Product Requirements Document (PRD)
## Fitur Pemesanan Tiket — Sistem E-Ticket Wisata Tadah Uwuk (`eticket-tadahuwuk`)

### 1. Ringkasan Produk
Fitur **Pemesanan Tiket** memungkinkan pengunjung wisata dan prosesi penglukatan **Tadah Uwuk** memilih jadwal kunjungan (tanggal dan sesi waktu WITA), mengisi data pemesan utama, meninjau informasi visual destinasi, lalu melanjutkan ke tahap berikutnya (kategori/paket tiket: *Sendiri*, *2 Orang*, atau *Rombongan*, jumlah peserta serta pengecualian biaya untuk anak usia < 5 tahun, data pengunjung/rombongan, pembayaran Midtrans/QRIS, dan penerbitan kode e-ticket unik).

### 2. Tujuan & Ruang Lingkup
* **Tujuan:** Menyediakan alur pemesanan tiket yang tenang, terstruktur, dan jelas agar pengunjung dapat menjadwalkan kunjungan serta menerima informasi e-ticket secara akurat.
* **Ruang Lingkup Halaman Awal (`/pesan-tiket`):**
  * Top navigation bar konsisten dengan beranda (`Tadah Uwuk`, tautan `Beranda`, `Informasi`, `Panduan`, `Agenda`, `Kontak`, tombol CTA `Pesan tiket ->`, dan ikon profil/akun).
  * Judul halaman **Pemesanan Tiket** beserta subjudul pengantar (*"Awali perjalanan menuju ketenangan. Pilih waktu dan lengkapi data kunjungan Anda."*).
  * Kartu **Waktu Kunjungan** (input tanggal kunjungan dan pilihan slot jam kunjungan dalam zona waktu **WITA**).
  * Kartu **Data Pemesan** (input **Nama Lengkap**, **Nomor WhatsApp** dengan awalan `+62`, dan **Email Aktif**).
  * Panel visual samping berupa foto penglukatan/pancuran suci dengan overlay teks **AIR SUCI · ALAM · TRADISI**, judul **Penglukatan Tadah Uwuk**, dan lokasi **Bangli, Bali - Indonesia**.
  * Tombol aksi utama **`Lanjut ▶`** di bagian kanan bawah untuk berpindah ke langkah pemesanan berikutnya.
* **Ruang Lingkup Lanjutan (Tahap Berikutnya dalam Alur Pemesanan):**
  * Pemilihan kategori/paket pengunjung (*Sendiri*, *2 Orang*, atau *Rombongan*), pencatatan jumlah peserta, dan pengecualian biaya untuk anak usia di bawah 5 tahun.
  * Pemrosesan pembayaran (termasuk integrasi Midtrans / QRIS sesuai arsitektur proyek) dan pembuatan kode e-ticket unik beserta validasi/check-in di dashboard petugas Filament.

### 3. Pengguna Target & User Stories
* **Pengunjung / Pemesan Tiket:**
  * *Sebagai pengunjung*, saya ingin memilih tanggal dan jam kunjungan (WITA) yang tersedia agar kedatangan saya tertib dan sesuai jadwal/kuota.
  * *Sebagai pengunjung*, saya ingin mengisi nama lengkap, nomor WhatsApp (`+62`), dan email aktif agar saya menerima konfirmasi pemesanan dan e-ticket.
  * *Sebagai pengunjung*, saya ingin melihat informasi singkat destinasi **Penglukatan Tadah Uwuk** saat mengisi form agar yakin dengan tempat dan suasana kunjungan.
  * *Sebagai pengunjung*, saya ingin menekan tombol **Lanjut** untuk melanjutkan ke detail paket/peserta dan pembayaran.
* **Petugas / Pengelola (`Filament`):**
  * Memantau data pemesanan, status pembayaran, kode tiket unik, dan kehadiran pengunjung pada saat hari kunjungan.

### 4. Kebutuhan Fungsional
1. **Navigasi & Akses Halaman:**
   * Klik tombol **`Pesan tiket ->`** pada navbar mengarah ke route `/pesan-tiket` (`resources/views/tiket/...` sesuai struktur view proyek).
   * Tautan navigasi (`Beranda`, `Informasi`, `Panduan`, `Agenda`, `Kontak`) dan ikon akun mengarah ke bagian/halaman yang sesuai.
2. **Bagian Waktu Kunjungan:**
   * **Tanggal Kunjungan:** Input tanggal dengan tampilan tanggal Indonesia (contoh pada desain: `Kamis, 12 November 2026`) dan ikon kalender di sisi kanan.
   * **Jam Kunjungan:** Pilihan slot waktu (`08.00 - 09.00`, `09.00 - 10.00`, `10.00 - 11.00`, `11.00 - 12.00`) dengan indikator slot aktif/terpilih (ikon centang `✓`) serta keterangan `Waktu setempat · WITA` di kanan atas baris slot.
3. **Bagian Data Pemesan:**
   * **Nama Lengkap:** Input teks wajib isi untuk nama pemesan utama (contoh placeholder: `Astri Paramita`).
   * **Nomor WhatsApp:** Input nomor ponsel dengan prefiks negara `+62` tampil di sisi kiri kolom input (contoh placeholder: `812 3456 7890`).
   * **Email Aktif:** Input alamat email aktif untuk pengiriman e-ticket dan kabar kunjungan (contoh placeholder: `paramita@gmail.com`).
4. **Panel Visual Destinasi:**
   * Menampilkan foto vertikal suasana penglukatan air suci di alam terbuka dengan sudut membulat (`rounded-2xl`) dan informasi di bagian bawah bertuliskan `AIR SUCI · ALAM · TRADISI`, `Penglukatan Tadah Uwuk`, dan `Bangli, Bali - Indonesia`.
5. **Aksi Lanjut (`Lanjut ▶`):**
   * Tombol aksi utama di pojok kanan bawah untuk memvalidasi input langkah pertama dan melanjutkan ke tahap pemesanan berikutnya.

### 5. Kebutuhan Non-Fungsional & Teknis
* **Stack Proyek:** Laravel, Livewire, Filament, Blade Template, Tailwind CSS, PHP 8.3.33 di lingkungan Laragon.
* **Responsivitas:** Tata letak dua kolom pada layar desktop (kolom form di kiri, kartu foto destinasi + tombol `Lanjut` di kanan) dan menumpuk rapi pada layar tablet/ponsel.
* **Validasi & Keamanan:** Validasi sisi server/form (tanggal valid, jam kunjungan dipilih, nama/WhatsApp/email valid), proteksi CSRF Laravel, dan sanitasi input.