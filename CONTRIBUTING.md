# Panduan Kontribusi — Tadah Uwuk

> **Draft untuk diskusi.** Semua pembagian di bawah adalah usulan. Tandai done/coret sesuai kesepakatan kelompok, lalu hapus catatan ini.
>
> Tujuan: 5 orang bisa mengerjakan fitur berbeda secara paralel tanpa saling menimpa, dengan ERD dan Figma yang sudah disepakati sebagai acuan.

---

## 1. Urutan kerja

| Fase | Siapa | Hasil | Syarat lanjut |
|---|---|---|---|
| **0. Fondasi** | Anggota 1 + 4 | Migration/model/seeder dari ERD, komponen UI + token warna dari Figma, skeleton route | `migrate:fresh --seed` sukses |
| **1. Eksekusi** | Semua orang | Fitur sesuai pembagian di bawah, masing-masing di branch sendiri | Fase 0 sudah di-merge ke `main` |
| **2. Integrasi** | Semua orang | PR kecil di-merge **tiap hari**, bukan di akhir | `main` selalu bisa dijalankan |

**Selama Fase 0, anggota 2, 3, dan 5 belum membuat fitur.** Mereka menyiapkan daftar halaman dari Figma dan acceptance criteria. Ini bagian dari kerja, bukan menunggu.

---

## 2. Pembagian 5 anggota (usulan)

| # | Peran | Fitur yang dikerjakan | Folder yang dimiliki | Contoh branch |
|---|---|---|---|---|
| **1** | Database & fondasi | Migration + model + relasi + seeder sesuai ERD, data master (event/jadwal/tiket), generator kode e-ticket | `database/`, `app/Models/`, `app/Services/` | `db/schema-erd` |
| **2** | Autentikasi & akun | Login, register, profil, ganti password, role pengunjung/admin, (opsional) lupa password | `app/Http/Controllers/Auth/`, `resources/views/auth/`, `routes/auth.php` | `fitur/auth` |
| **3** | Pemesanan & e-ticket | Pilih tanggal/jam kunjungan, jumlah tiket, checkout, pembayaran, e-ticket + QR, riwayat & status pesanan | `app/Http/Controllers/Booking/`, `app/Models/Order*`, `resources/views/bookings/` | `fitur/booking-e-ticket` |
| **4** | Halaman publik & UI | Landing page, panduan penglukatan, agenda & status kepadatan, kontak, testimoni + form ulasan, komponen bersama | `resources/views/pages/`, `resources/views/layouts/`, `resources/views/components/` | `fitur/publik-ui` |
| **5** | Admin & laporan | Dashboard admin, kelola jadwal/kepadatan, kelola pesanan & pembayaran, moderasi ulasan, laporan | `app/Http/Controllers/Admin/`, `resources/views/admin/`, `routes/admin.php` | `fitur/admin` |

**Catatan penting:**
- Anggota 1 **tidak mengambil fitur UI**. Dia penjaga skema database.
- Anggota 4 pemilik komponen & warna. Anggota lain **memakai** komponen, tidak mengubahnya.
- Anggota 5 boleh memakai layout utama milik Anggota 4; kalau butuh ubahan, minta dulu lewat chat.
- Kalau ada fitur yang tidak masuk tabel ini, **diskusikan dulu** sebelum siapa pun mulai.

---

## 3. File panas (wajib koordinasi)

File ini paling sering bentrok. Pemiliknya harus dikabari sebelum diubah.

| File | Pemilik | Aturan untuk lainnya |
|---|---|---|
| `database/migrations/*`, `app/Models/*` | Anggota 1 | Request perubahan, jangan edit langsung |
| `routes/web.php` | Anggota 1 | Tambah blok route di **bawah**, jangan urut ulang yang lama |
| `resources/views/layouts/*`, `resources/views/components/*` | Anggota 4 | Pakai saja; minta komponen baru kalau belum ada |
| `composer.json`, `composer.lock` | Anggota 1 | **Dilarang** `composer require` tanpa diskusi |
| `package.json`, `package-lock.json` | Anggota 4 | **Dilarang** `npm install` tanpa diskusi |
| `config/*`, `.env.example` | Anggota 1 | Kabari dulu |
| `.env` | — | **Tidak pernah di-commit** |
| `resources/views/pages/home.blade.php` | Anggota 4 | Anggota lain jangan menyentuh |

---

## 4. Aturan branch, commit, PR

- **1 fitur = 1 branch**, umur maksimal **3 hari**. Branch lama = konflik besar.
- Nama branch: `fitur/<nama>`, `db/<nama>`, `admin/<nama>` — huruf kecil, pakai `-`.
- Commit kecil dan sering. Pesan commit: `feat: ...`, `fix: ...`, `docs: ...`, `style: ...`.
- Push minimal **sekali sehari**, walau fitur belum selesai (aman karena di branch sendiri).
- Tiap mulai kerja: `git checkout main && git pull origin main`.
- Tiap pagi: `git pull --rebase origin main` di branch masing-masing.
- **Wajib PR** ke `main`. Disarankan aktifkan branch protection agar tidak ada yang lolos langsung.
- Merge cepat, jangan kumpulkan 5 PR sampai akhir.

---

## 5. Aturan database

- Nama tabel, kolom, dan relasi **harus sama persis dengan ERD** yang sudah presentasi.
- **Dilarang mengubah migration yang sudah di-push.** Perubahan skema = buat migration baru.
- Semua perubahan skema lewat Anggota 1.
- Sebelum mulai fitur, jalankan `php artisan migrate:fresh --seed` agar data dummy tersedia.
- Jangan hardcode ID data dummy di view/controller; pakai seeder.

---

## 6. Konvensi untuk vibe coding

AI tiap orang harus menghasilkan gaya kode yang sama. Sebelum mulai, baca `AGENTS.md` dan file ini.

- Dilarang **refactor struktur folder**, rename file, atau "merapikan" kode orang lain.
- Dilarang menginstall package/library baru tanpa diskusi (panas: `composer.json`, `package.json`).
- Pakai komponen yang sudah ada. Kalau belum ada, minta Anggota 4 buatkan.
- Pakai token warna yang sudah ditentukan, jangan hardcode hex baru. Acuan dari Figma/landing:
  - Hijau tua `#073d32` / `#153e34` / `#19483d`
  - Emas `#e5bd65` / `#d9ae55`
  - Krem `#f4f1e8` / `#f5f0e6`
  - Teks abu `#53675d` / `#899087`
- Nama route memakai dot: `bookings.index`, `admin.orders.index`.
- Nama komponen Blade memakai kebab-case.
- Jangan menulis komentar "TODO" tanpa pemilik dan target.
- Kalau AI mengusulkan perubahan di file panas, **tolak dan diskusikan** dulu.

---

## 7. Definition of Done (sebelum PR dianggap selesai)

- [ ] Tampilan sesuai Figma, desktop **dan** mobile
- [ ] Memakai komponen bersama, bukan bikin versi sendiri
- [ ] Validasi form + pesan error
- [ ] Ada state kosong dan loading
- [ ] Hak akses sesuai role (pengunjung vs admin)
- [ ] `php artisan migrate:fresh --seed` masih sukses
- [ ] Tidak ada file panas yang tersentuh tanpa koordinasi
- [ ] PR sudah dilihat minimal 1 orang

---

## 8. Yang perlu diputuskan saat diskusi

- [ ] Pembagian 5 peran di atas disetujui / diganti
- [ ] Siapa pengganti kalau Anggota 1 atau 4 berhalangan
- [ ] Skema tabel final sesuai ERD ( sudah cocok atau ada revisi )
- [ ] Metode pembayaran yang dipakai (manual transfer / QRIS / lainnya)
- [ ] Admin memakai layout utama atau layout terpisah
- [ ] Aktifkan branch protection di `main`: ya / tidak
- [ ] Jadwal sinkron harian (jam berapa)
