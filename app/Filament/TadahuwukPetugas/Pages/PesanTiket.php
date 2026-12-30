<?php

namespace App\Filament\TadahuwukPetugas\Pages;

use BackedEnum;
use Carbon\Carbon;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use UnitEnum;

class PesanTiket extends Page
{
    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-ticket';

    protected static ?string $navigationLabel = 'Pesan Tiket';

    protected static string | UnitEnum | null $navigationGroup = 'Menu Utama';

    protected static ?int $navigationSort = 4;

    protected static ?string $slug = 'pesan-tiket';

    protected string $view = 'filament.petugas.pesan-tiket';

    // Data Pemesan Utama (usia default kosong agar ringkasan mulai dari 0)
    public string $nama = '';
    public string $no_wa = '';
    public string $kode_negara = '+62';
    public string $email = '';
    public string $jenis_kelamin = 'Perempuan';
    public string|int|null $usia = '';
    public string $agama = 'Hindu';
    public string $warga_negara = 'WNI';

    // Anggota Rombongan (default kosong [] saat menu dibuka)
    public array $rombongan = [];

    // Metode pembayaran offline (cash | qris)
    public string $metode_pembayaran = '';

    // State Tampilan Detail Data Tiket setelah berhasil simpan
    public bool $showDetailView = false;
    public array $createdTicket = [];

    public function mount(): void
    {
        $this->resetForm();
    }

    public function getTitle(): string
    {
        return '';
    }

    public function tambahAnggota(): void
    {
        $this->rombongan[] = [
            'nama' => '',
            'jenis_kelamin' => 'Laki-laki',
            'usia' => '',
            'agama' => 'Hindu',
            'warga_negara' => 'WNI',
        ];
    }

    public function hapusAnggota(int $index): void
    {
        if (isset($this->rombongan[$index])) {
            unset($this->rombongan[$index]);
            $this->rombongan = array_values($this->rombongan);
        }
    }

    public function getTarifDewasa(): int
    {
        if (Schema::hasTable('harga_tiket')) {
            $row = DB::table('harga_tiket')->where('harga', '>', 0)->orderBy('umur_min')->first();
            if ($row) {
                return (int) ((array) $row)['harga'];
            }
        }

        return 15000;
    }

public function hitungTiketByUsia(string|int|null $usia, ?int $tarifDewasa = null): array
    {
        if ($usia === '' || $usia === null || ! is_numeric($usia)) {
            return [
                'terisi' => false,
                'kategori' => null,
                'harga' => 0,
                'id_harga' => null,
            ];
        }

        $umur = max(0, (int) $usia);
        $tarifDewasa ??= $this->getTarifDewasa();

        $fallbackIdDewasa = null;
        $fallbackIdAnak = null;

        if (Schema::hasTable('harga_tiket')) {
            $hargaRows = DB::table('harga_tiket')->orderByDesc('umur_min')->get();
            foreach ($hargaRows as $r) {
                $arr = (array) $r;
                $nominal = (int) ($arr['harga'] ?? 0);
                $idHarga = $arr['id_harga'] ?? null;

                if ($nominal > 0 && $fallbackIdDewasa === null) {
                    $fallbackIdDewasa = $idHarga;
                } elseif ($nominal === 0 && $fallbackIdAnak === null) {
                    $fallbackIdAnak = $idHarga;
                }

                $min = (int) ($arr['umur_min'] ?? 0);
                $max = isset($arr['umur_max']) && $arr['umur_max'] !== null ? (int) $arr['umur_max'] : 999;

                if ($umur >= $min && $umur <= $max) {
                    return [
                        'terisi' => true,
                        'kategori' => $nominal === 0 ? 'anak' : 'dewasa',
                        'harga' => $nominal,
                        'id_harga' => $idHarga,
                    ];
                }
            }
        }

        if ($umur < 5) {
            return [
                'terisi' => true,
                'kategori' => 'anak',
                'harga' => 0,
                'id_harga' => $fallbackIdAnak,
            ];
        }

        return [
            'terisi' => true,
            'kategori' => 'dewasa',
            'harga' => $tarifDewasa,
            'id_harga' => $fallbackIdDewasa,
        ];
    }

    public function getSummaryProperty(): array
    {
        $nowWita = now()->timezone('Asia/Makassar')->locale('id');
        $tarifDewasa = $this->getTarifDewasa();

        $jumlahDewasa = 0;
        $jumlahAnak = 0;
        $subtotalDewasa = 0;

        $pemesanTiket = $this->hitungTiketByUsia($this->usia, $tarifDewasa);
        if ($pemesanTiket['terisi']) {
            if ($pemesanTiket['kategori'] === 'anak') {
                $jumlahAnak++;
            } else {
                $jumlahDewasa++;
                $subtotalDewasa += $pemesanTiket['harga'];
            }
        }

        $anggotaPrices = [];
        foreach ($this->rombongan as $idx => $anggota) {
            $info = $this->hitungTiketByUsia($anggota['usia'] ?? '', $tarifDewasa);
            $anggotaPrices[$idx] = $info['harga'];

            if ($info['terisi']) {
                if ($info['kategori'] === 'anak') {
                    $jumlahAnak++;
                } else {
                    $jumlahDewasa++;
                    $subtotalDewasa += $info['harga'];
                }
            }
        }

        $jumlahTiket = $jumlahDewasa + $jumlahAnak;

        return [
            'tanggal_label' => $nowWita->translatedFormat('l, d F Y'),
            'harga_dewasa' => $tarifDewasa,
            'pemesan_harga' => $pemesanTiket['harga'],
            'anggota_prices' => $anggotaPrices,
            'jumlah_tiket' => $jumlahTiket,
            'jumlah_dewasa' => $jumlahDewasa,
            'jumlah_anak' => $jumlahAnak,
            'subtotal_dewasa' => $subtotalDewasa,
            'subtotal_anak' => 0,
            'total_bayar' => $subtotalDewasa,
        ];
    }

    public function simpanPemesanan(): void
    {
        $rules = [
            'nama' => ['required', 'string', 'max:100'],
            'no_wa' => ['required', 'string', 'max:20'],
            'kode_negara' => ['nullable', 'string', 'max:10', 'regex:/^\+\d{1,5}$/'],
            'email' => ['nullable', 'email', 'max:100'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan,Tidak Memberitahu'],
            'usia' => ['required', 'integer', 'min:0', 'max:120'],
            'agama' => ['required', 'in:Hindu,Islam,Kristen,Katolik,Buddha,Konghucu,Tidak Memberitahu'],
            'warga_negara' => ['required', 'in:WNI,WNA'],
            'metode_pembayaran' => ['required', 'in:cash,qris'],
        ];

        $messages = [
            'nama.required' => 'Nama lengkap pemesan wajib diisi.',
            'nama.max' => 'Nama lengkap pemesan maksimal 100 karakter.',
            'no_wa.required' => 'Nomor WhatsApp wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.max' => 'Alamat email maksimal 100 karakter.',
            'usia.required' => 'Usia pemesan wajib diisi untuk menentukan tarif tiket.',
            'usia.integer' => 'Usia pemesan harus berupa angka.',
            'metode_pembayaran.required' => 'Pilih metode pembayaran (Cash atau QRIS) terlebih dahulu.',
            'metode_pembayaran.in' => 'Metode pembayaran harus Cash atau QRIS.',
        ];

        foreach ($this->rombongan as $idx => $anggota) {
            $no = $idx + 1;
            $rules["rombongan.{$idx}.nama"] = ['required', 'string', 'max:100'];
            $rules["rombongan.{$idx}.jenis_kelamin"] = ['required', 'in:Laki-laki,Perempuan,Tidak Memberitahu'];
            $rules["rombongan.{$idx}.usia"] = ['required', 'integer', 'min:0', 'max:120'];
            $rules["rombongan.{$idx}.agama"] = ['required', 'in:Hindu,Islam,Kristen,Katolik,Buddha,Konghucu,Tidak Memberitahu'];
            $rules["rombongan.{$idx}.warga_negara"] = ['required', 'in:WNI,WNA'];

            $messages["rombongan.{$idx}.nama.required"] = "Nama anggota rombongan #{$no} wajib diisi.";
            $messages["rombongan.{$idx}.nama.max"] = "Nama anggota rombongan #{$no} maksimal 100 karakter.";
            $messages["rombongan.{$idx}.usia.required"] = "Usia anggota rombongan #{$no} wajib diisi.";
        }

        $this->email = trim($this->email);
        $this->validate($rules, $messages);

        $nowWita = now()->timezone('Asia/Makassar')->locale('id');
        $today = $nowWita->toDateString();
        $tarifDewasa = $this->getTarifDewasa();

        $stafCols = Schema::hasTable('staf_internal') ? Schema::getColumnListing('staf_internal') : [];
        $stafPk = in_array('id_staf', $stafCols, true) ? 'id_staf' : 'id';
        $stafId = Auth::id() ?? (! empty($stafCols) ? DB::table('staf_internal')->value($stafPk) : null);

        $pesertaList = [];

        $kodeNegara = preg_match('/^\+\d{1,5}$/', trim($this->kode_negara)) ? trim($this->kode_negara) : '+62';
        $rawWa = preg_replace('/[^0-9]/', '', $this->no_wa) ?? '';
        $rawWa = ltrim($rawWa, '0');
        $noWaLengkap = $kodeNegara . $rawWa;

        $infoPemesan = $this->hitungTiketByUsia($this->usia, $tarifDewasa);
        $pesertaList[] = [
            'nama' => trim($this->nama),
            'no_wa' => $noWaLengkap,
            'email' => filled($this->email) ? strtolower(trim($this->email)) : null,
            'jenis_kelamin' => $this->jenis_kelamin,
            'usia' => (int) $this->usia,
            'agama' => $this->agama,
            'warga_negara' => $this->warga_negara,
            'harga' => $infoPemesan['harga'],
            'id_harga' => $infoPemesan['id_harga'],
            'kategori' => $infoPemesan['kategori'],
        ];

        foreach ($this->rombongan as $anggota) {
            $infoAnggota = $this->hitungTiketByUsia($anggota['usia'], $tarifDewasa);
            $pesertaList[] = [
                'nama' => trim($anggota['nama']),
                'no_wa' => $noWaLengkap,
                'jenis_kelamin' => $anggota['jenis_kelamin'],
                'usia' => (int) $anggota['usia'],
                'agama' => $anggota['agama'],
                'warga_negara' => $anggota['warga_negara'],
                'harga' => $infoAnggota['harga'],
                'id_harga' => $infoAnggota['id_harga'],
                'kategori' => $infoAnggota['kategori'],
            ];
        }

        $totalTiket = count($pesertaList);
        $jumlahDewasa = collect($pesertaList)->where('harga', '>', 0)->count();
        $jumlahAnak = collect($pesertaList)->where('harga', 0)->count();
        $totalBayar = collect($pesertaList)->sum('harga');
        $metodePembayaran = $this->metode_pembayaran;

        $kodeTiket = '';

       $result = DB::transaction(function () use ($nowWita, $today, $stafId, $pesertaList, $totalTiket, $totalBayar, $metodePembayaran, &$kodeTiket) {
            $prefix = 'TU-' . $nowWita->format('ym'); // contoh Des 2026: TU-2612
            $nextNumber = 1;

            if (Schema::hasTable('e_ticket')) {
                $existingKodes = DB::table('e_ticket')
                    ->where('kode_unik', 'like', $prefix . '%')
                    ->lockForUpdate()
                    ->pluck('kode_unik');

                $maxNumber = 0;
                foreach ($existingKodes as $existingKode) {
                    $suffix = substr($existingKode, strlen($prefix));
                    if (ctype_digit($suffix)) {
                        $maxNumber = max($maxNumber, (int) $suffix);
                    }
                }
                $nextNumber = $maxNumber + 1;
            }

            $kodeTiket = $prefix . str_pad((string) $nextNumber, 2, '0', STR_PAD_LEFT);
            
            $isPhoneCol = fn (string $col): bool => (bool) preg_match('/(^|_)(wa|hp)($|_)|whatsapp|telepon|telp|phone|handphone|kontak/i', $col)
                && ! preg_match('/^(id_|is_|status_|nama_|tgl_|tanggal_|waktu_|created_|updated_|kode_|email_)/i', $col);
                
            // 1. Kuota harian
            $idKuota = null;
            if (Schema::hasTable('kuota_harian')) {
                $kuotaCols = Schema::getColumnListing('kuota_harian');
                $kuotaRow = in_array('tanggal_kunjungan', $kuotaCols, true)
                    ? DB::table('kuota_harian')->where('tanggal_kunjungan', $today)->first()
                    : DB::table('kuota_harian')->first();

                if ($kuotaRow) {
                    $idKuota = ((array) $kuotaRow)['id_kuota'] ?? null;
                } else {
                    $kuotaInsert = [];
                    if (in_array('tanggal_kunjungan', $kuotaCols, true)) {
                        $kuotaInsert['tanggal_kunjungan'] = $today;
                    }
                    foreach (['kuota_harian', 'kuota_maksimal', 'kapasitas', 'total_kuota', 'kuota'] as $kCol) {
                        if (in_array($kCol, $kuotaCols, true)) {
                            $kuotaInsert[$kCol] = 100;
                        }
                    }
                    foreach (['kuota_terpakai', 'terpakai'] as $tCol) {
                        if (in_array($tCol, $kuotaCols, true)) {
                            $kuotaInsert[$tCol] = 0;
                        }
                    }
                    $kuotaInsert = $this->fillMissingDefaults('kuota_harian', $kuotaInsert, $nowWita, $stafId, $kodeTiket);
                    $idKuota = DB::table('kuota_harian')->insertGetId($kuotaInsert);
                }
            }

            // 2. Pengunjung (Opsi B: pakai ulang id_pengunjung jika email sudah terdaftar)
            $idPengunjung = null;
            if (Schema::hasTable('pengunjung')) {
                $pCols = Schema::getColumnListing('pengunjung');
                $emailPemesan = $pesertaList[0]['email'];

                if ($emailPemesan !== null && in_array('email', $pCols, true)) {
                    $existing = DB::table('pengunjung')
                        ->where('email', $emailPemesan)
                        ->first();
                    if ($existing) {
                        $existingArr = (array) $existing;
                        $idPengunjung = $existingArr['id_pengunjung'] ?? $existingArr['id'] ?? null;
                    }
                }

                if (! $idPengunjung) {
                    $pInsert = [];
                    if (in_array('nama_lengkap', $pCols, true)) {
                        $pInsert['nama_lengkap'] = $pesertaList[0]['nama'];
                    } elseif (in_array('nama', $pCols, true)) {
                        $pInsert['nama'] = $pesertaList[0]['nama'];
                    }
                    if (in_array('email', $pCols, true)) {
                        $pInsert['email'] = $emailPemesan;
                    }
                    foreach ($pCols as $col) {
                        if ($isPhoneCol($col)) {
                            $pInsert[$col] = $pesertaList[0]['no_wa'];
                        }
                    }
                    if (in_array('password', $pCols, true)) {
                        $pInsert['password'] = bcrypt(Str::random(16));
                    }
                    $pInsert = $this->fillMissingDefaults('pengunjung', $pInsert, $nowWita, $stafId, $kodeTiket);
                    $idPengunjung = DB::table('pengunjung')->insertGetId($pInsert);
                }
            }

            // 3. Pemesanan tiket
            $pemCols = Schema::getColumnListing('pemesanan_tiket');
            $pemInsert = [];
            if ($idKuota && in_array('id_kuota', $pemCols, true)) {
                $pemInsert['id_kuota'] = $idKuota;
            }
            if ($idPengunjung && in_array('id_pengunjung', $pemCols, true)) {
                $pemInsert['id_pengunjung'] = $idPengunjung;
            }
            if ($stafId && in_array('id_staf', $pemCols, true)) {
                $pemInsert['id_staf'] = $stafId;
            }
            if (in_array('nama_pemesan', $pemCols, true)) {
                $pemInsert['nama_pemesan'] = $pesertaList[0]['nama'];
            }
            foreach ($pemCols as $col) {
                if ($isPhoneCol($col)) {
                    $pemInsert[$col] = $pesertaList[0]['no_wa'];
                }
            }
            if (in_array('jam_kunjungan', $pemCols, true)) {
                $pemInsert['jam_kunjungan'] = $nowWita->toTimeString();
            }
            foreach (['tanggal_pemesanan', 'waktu_pemesanan', 'created_at', 'updated_at'] as $dtCol) {
                if (in_array($dtCol, $pemCols, true)) {
                    $pemInsert[$dtCol] = $nowWita->toDateTimeString();
                }
            }
            if (in_array('jumlah_tiket', $pemCols, true)) {
                $pemInsert['jumlah_tiket'] = $totalTiket;
            }
            foreach (['total_biaya', 'total_bayar', 'total_harga'] as $totCol) {
                if (in_array($totCol, $pemCols, true)) {
                    $pemInsert[$totCol] = $totalBayar;
                }
            }
            foreach (['status_pesanan', 'status_pembayaran', 'status'] as $stCol) {
                if (in_array($stCol, $pemCols, true)) {
                    $pemInsert[$stCol] = 'lunas';
                }
            }
            foreach (['jenis_pemesanan', 'metode_pemesanan'] as $jpCol) {
                if (in_array($jpCol, $pemCols, true)) {
                    $colInfo = collect(DB::select("SHOW COLUMNS FROM `pemesanan_tiket` WHERE Field = ?", [$jpCol]))->first();
                    $typeStr = strtolower((string) ($colInfo->Type ?? ''));
                    if (str_contains($typeStr, "'offline'")) {
                        $pemInsert[$jpCol] = 'offline';
                    } elseif (str_contains($typeStr, "'loket'")) {
                        $pemInsert[$jpCol] = 'loket';
                    }
                }
            }

            $pemInsert = $this->fillMissingDefaults('pemesanan_tiket', $pemInsert, $nowWita, $stafId, $kodeTiket);
            $idPemesanan = DB::table('pemesanan_tiket')->insertGetId($pemInsert);

            // 4. E-ticket
            if (Schema::hasTable('e_ticket')) {
                $etCols = Schema::getColumnListing('e_ticket');
                $etInsert = [
                    'id_pemesanan' => $idPemesanan,
                    'kode_unik' => $kodeTiket,
                ];
                foreach (['status_tiket', 'status'] as $stCol) {
                    if (in_array($stCol, $etCols, true)) {
                        $etInsert[$stCol] = 'aktif';
                    }
                }
                $etInsert = $this->fillMissingDefaults('e_ticket', $etInsert, $nowWita, $stafId, $kodeTiket);
                DB::table('e_ticket')->insert($etInsert);
            }

            // 5. Detail pemesanan
            $detCols = Schema::getColumnListing('detail_pemesanan');
            $hasHargaTable = Schema::hasTable('harga_tiket');
            $defaultIdHargaDewasa = $hasHargaTable
                ? (DB::table('harga_tiket')->where('harga', '>', 0)->orderBy('umur_min')->value('id_harga') ?? DB::table('harga_tiket')->value('id_harga'))
                : null;
            $defaultIdHargaAnak = $hasHargaTable
                ? (DB::table('harga_tiket')->where('harga', 0)->orderBy('umur_min')->value('id_harga') ?? $defaultIdHargaDewasa)
                : null;
            $detailIds = [];

            foreach ($pesertaList as $person) {
                $detInsert = [
                    'id_pemesanan' => $idPemesanan,
                ];
                if (in_array('id_harga', $detCols, true)) {
                    $fallbackId = (($person['usia'] ?? 5) < 5) ? $defaultIdHargaAnak : $defaultIdHargaDewasa;
                    $resolvedIdHarga = $person['id_harga'] ?? $fallbackId;

                    if ($resolvedIdHarga === null) {
                        throw new \RuntimeException('Tabel harga_tiket masih kosong. Isi minimal 1 kategori harga terlebih dahulu.');
                    }

                    $detInsert['id_harga'] = $resolvedIdHarga;
                }
                if (in_array('nama_pengunjung', $detCols, true)) {
                    $detInsert['nama_pengunjung'] = $person['nama'];
                } elseif (in_array('nama_lengkap', $detCols, true)) {
                    $detInsert['nama_lengkap'] = $person['nama'];
                } elseif (in_array('nama', $detCols, true)) {
                    $detInsert['nama'] = $person['nama'];
                }
                if (in_array('jenis_kelamin', $detCols, true)) {
                    $detInsert['jenis_kelamin'] = $person['jenis_kelamin'];
                }
                if (in_array('umur', $detCols, true)) {
                    $detInsert['umur'] = $person['usia'];
                } elseif (in_array('usia', $detCols, true)) {
                    $detInsert['usia'] = $person['usia'];
                }
                foreach (['harga_dikenakan', 'harga_satuan', 'subtotal', 'harga'] as $hCol) {
                    if (in_array($hCol, $detCols, true)) {
                        $detInsert[$hCol] = $person['harga'];
                    }
                }
                if (in_array('agama', $detCols, true)) {
                    $detInsert['agama'] = $person['agama'];
                }
                if (in_array('warga_negara', $detCols, true)) {
                    $detInsert['warga_negara'] = $person['warga_negara'];
                }
                foreach ($detCols as $col) {
                    if ($isPhoneCol($col)) {
                        $detInsert[$col] = $person['no_wa'];
                    }
                }

                $detInsert = $this->fillMissingDefaults('detail_pemesanan', $detInsert, $nowWita, $stafId, $kodeTiket);
                $detailIds[] = DB::table('detail_pemesanan')->insertGetId($detInsert);
            }

            // 6. Catat pembayaran offline ke transaksi_pembayaran
            if (Schema::hasTable('transaksi_pembayaran')) {
                DB::table('transaksi_pembayaran')->insert([
                    'id_pemesanan' => $idPemesanan,
                    'metode' => $metodePembayaran,
                    'status_pembayaran' => 'paid',
                    'jumlah_bayar' => $totalBayar,
                    'waktu_transaksi' => $nowWita->toDateTimeString(),
                    'waktu_bayar' => $nowWita->toDateTimeString(),
                ]);
            }

            return [
                'id_pemesanan' => $idPemesanan,
                'detail_ids' => $detailIds,
            ];
        });

        $rombonganFormatted = [];
        foreach (array_slice($pesertaList, 1) as $i => $anggota) {
            $rombonganFormatted[] = [
                'no' => str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT),
                'nama' => $anggota['nama'],
                'jenis_kelamin' => $anggota['jenis_kelamin'],
                'usia' => $anggota['usia'],
                'agama' => $anggota['agama'],
                'warga_negara' => $anggota['warga_negara'],
                'harga' => $anggota['harga'],
                'is_gratis' => $anggota['harga'] === 0,
            ];
        }

        $this->createdTicket = [
            'kode' => $kodeTiket,
            'id_pemesanan' => $result['id_pemesanan'],
            'detail_ids' => $result['detail_ids'],
            'tanggal_kunjungan' => $nowWita->translatedFormat('d F Y'),
            'waktu_pemesanan' => $nowWita->translatedFormat('d M Y, H:i') . ' WITA',
            'waktu_masuk' => null,
            'validasi_terakhir' => null,
            'pemesan' => $pesertaList[0],
            'rombongan' => $rombonganFormatted,
            'has_anak_gratis' => $jumlahAnak > 0,
            'jumlah_tiket' => $totalTiket,
            'jumlah_dewasa' => $jumlahDewasa,
            'jumlah_anak' => $jumlahAnak,
            'total_bayar' => $totalBayar,
            'metode_pembayaran' => $metodePembayaran,
            'sudah_checkin' => false,
        ];

      $this->validasiMasukLangsung();
    }

    public function validasiMasukLangsung(): void
    {
        if (empty($this->createdTicket['detail_ids']) || ($this->createdTicket['sudah_checkin'] ?? false)) {
            $this->redirect(DashboardAdmin::getUrl(), navigate: false);
            return;
        }

        $columns = Schema::getColumnListing('verifikasi_kedatangan');
        $stafCols = Schema::hasTable('staf_internal') ? Schema::getColumnListing('staf_internal') : [];
        $stafPk = in_array('id_staf', $stafCols, true) ? 'id_staf' : 'id';
        $stafId = Auth::id() ?? (! empty($stafCols) ? DB::table('staf_internal')->value($stafPk) : null);
        $nowWita = now()->timezone('Asia/Makassar')->locale('id');

        $statusKehadiranVal = 'hadir';
        if (in_array('status_kehadiran', $columns, true)) {
            $colInfo = collect(DB::select("SHOW COLUMNS FROM `verifikasi_kedatangan` WHERE Field = 'status_kehadiran'"))->first();
            $typeStr = strtolower((string) ($colInfo->Type ?? ''));
            if (str_starts_with($typeStr, 'enum(')) {
                if (str_contains($typeStr, "'hadir'")) {
                    $statusKehadiranVal = 'hadir';
                } elseif (str_contains($typeStr, "'sudah_masuk'")) {
                    $statusKehadiranVal = 'sudah_masuk';
                } elseif (str_contains($typeStr, "'masuk'")) {
                    $statusKehadiranVal = 'masuk';
                } else {
                    preg_match("/'([^']+)'/", (string) ($colInfo->Type ?? ''), $m);
                    $statusKehadiranVal = $m[1] ?? 'hadir';
                }
            }
        }

        DB::transaction(function () use ($columns, $stafId, $nowWita, $statusKehadiranVal) {
            foreach ($this->createdTicket['detail_ids'] as $idDetail) {
                if (DB::table('verifikasi_kedatangan')->where('id_detail', $idDetail)->exists()) {
                    continue;
                }

                $insertData = ['id_detail' => $idDetail];
                if (in_array('id_staf', $columns, true) && $stafId) {
                    $insertData['id_staf'] = $stafId;
                }
                foreach (['waktu_verifikasi', 'waktu_masuk', 'tanggal_verifikasi', 'created_at', 'updated_at'] as $timeCol) {
                    if (in_array($timeCol, $columns, true)) {
                        $insertData[$timeCol] = $nowWita->toDateTimeString();
                    }
                }
                if (in_array('status_kehadiran', $columns, true)) {
                    $insertData['status_kehadiran'] = $statusKehadiranVal;
                }
                if (in_array('status_verifikasi', $columns, true)) {
                    $insertData['status_verifikasi'] = $statusKehadiranVal;
                }

                $insertData = $this->fillMissingDefaults('verifikasi_kedatangan', $insertData, $nowWita, $stafId, $this->createdTicket['kode']);

                DB::table('verifikasi_kedatangan')->insert($insertData);
            }
        });

        $this->createdTicket['sudah_checkin'] = true;
        $this->createdTicket['waktu_masuk'] = $nowWita->format('H.i') . ' WITA';
        $this->createdTicket['validasi_terakhir'] = $nowWita->translatedFormat('d M Y, H:i') . ' WITA';

        Notification::make()
            ->title('Pengunjung Berhasil Check-In')
            ->body("Seluruh pengunjung tiket {$this->createdTicket['kode']} dicatat masuk pukul {$nowWita->format('H.i')} WITA.")
            ->success()
            ->send();

        $this->redirect(DashboardAdmin::getUrl(), navigate: false);
    }

    public function resetForm(): void
    {
        $this->nama = '';
        $this->no_wa = '';
        $this->kode_negara = '+62';
        $this->dispatch('reset-wa-petugas');
        $this->email = '';
        $this->jenis_kelamin = 'Perempuan';
        $this->usia = '';
        $this->agama = 'Hindu';
        $this->warga_negara = 'WNI';
        $this->rombongan = [];
        $this->metode_pembayaran = '';
        $this->resetErrorBag();
    }

    protected function fillMissingDefaults(string $table, array $data, Carbon $now, mixed $stafId, string $kodeTiket): array
    {
        $columns = DB::select("SHOW COLUMNS FROM `{$table}`");
        foreach ($columns as $col) {
            $field = $col->Field;
            if (array_key_exists($field, $data)) {
                continue;
            }
            if (str_contains(strtolower((string) $col->Extra), 'auto_increment')) {
                continue;
            }
            if ($col->Null === 'YES' || $col->Default !== null) {
                continue;
            }

            $type = strtolower((string) $col->Type);
            if (str_contains($type, 'int') || str_contains($type, 'decimal') || str_contains($type, 'float') || str_contains($type, 'double')) {
                $data[$field] = 0;
            } elseif (str_contains($type, 'datetime') || str_contains($type, 'timestamp')) {
                $data[$field] = $now->toDateTimeString();
            } elseif (str_contains($type, 'date')) {
                $data[$field] = $now->toDateString();
            } elseif (str_contains($type, 'time')) {
                $data[$field] = $now->toTimeString();
            } elseif (str_starts_with($type, 'enum(')) {
                preg_match("/'([^']+)'/", $type, $matches);
                $data[$field] = $matches[1] ?? '';
            } else {
                $data[$field] = '-';
            }
        }

        return $data;
    }
}