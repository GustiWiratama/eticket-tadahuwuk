<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TiketController extends Controller
{
    /**
     * Tampilkan halaman formulir pemesanan tiket (Step 1).
     */
    public function create(Request $request)
    {
        // Slot jam kunjungan yang tersedia sesuai spesifikasi WITA
        $slots = [
            '08.00 - 09.00',
            '09.00 - 10.00',
            '10.00 - 11.00',
            '11.00 - 12.00',
        ];

        // Default tanggal sesuai spesifikasi desain: Kamis, 12 November 2026
        $defaultDate = '2026-11-12';
        $defaultSlot = '09.00 - 10.00';

        // Ambil data dari session jika pemesan sebelumnya sudah mengisi
        $savedData = session('tiket_draft', [
            'tanggal_kunjungan' => $defaultDate,
            'jam_kunjungan' => $defaultSlot,
            'nama_lengkap' => 'Astri Paramita',
            'whatsapp' => '812 3456 7890',
            'email' => 'paramita@gmail.com',
            'kategori' => 'sendiri',
            'jumlah_peserta' => 1,
            'jumlah_anak' => 0,
        ]);

        return view('tiket.create', [
            'slots' => $slots,
            'defaultDate' => $savedData['tanggal_kunjungan'] ?? $defaultDate,
            'defaultSlot' => $savedData['jam_kunjungan'] ?? $defaultSlot,
            'savedData' => $savedData,
        ]);
    }

    /**
     * Alias untuk navigasi lama atau redirect ke pemesanan tiket.
     */
    public function index(Request $request)
    {
        return $this->create($request);
    }

    /**
     * Simpan / validasi data pemesanan tiket (mendukung alur multi-step & API JSON).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_kunjungan' => ['required', 'string'],
            'jam_kunjungan' => ['required', 'string', 'in:08.00 - 09.00,09.00 - 10.00,10.00 - 11.00,11.00 - 12.00'],
            'nama_lengkap' => ['required', 'string', 'min:3', 'max:100'],
            'whatsapp' => ['required', 'string', 'min:7', 'max:20'],
            'email' => ['required', 'email', 'max:100'],
            'kategori' => ['nullable', 'string', 'in:sendiri,pasangan,rombongan'],
            'jumlah_peserta' => ['nullable', 'integer', 'min:1', 'max:100'],
            'jumlah_anak' => ['nullable', 'integer', 'min:0', 'max:50'],
            'step' => ['nullable', 'integer', 'min:1', 'max:3'],
        ], [
            'tanggal_kunjungan.required' => 'Tanggal kunjungan wajib dipilih.',
            'jam_kunjungan.required' => 'Jam kunjungan wajib dipilih.',
            'jam_kunjungan.in' => 'Pilihan jam kunjungan tidak valid.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nama_lengkap.min' => 'Nama lengkap minimal 3 karakter.',
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        // Simpan state pemesanan ke session
        $draft = array_merge(session('tiket_draft', []), $validated);
        
        // Buat kode booking e-ticket unik jika belum ada
        if (empty($draft['booking_code'])) {
            $dateClean = str_replace('-', '', $validated['tanggal_kunjungan'] ?? date('Ymd'));
            $draft['booking_code'] = 'TUWUK-' . $dateClean . '-' . strtoupper(substr(uniqid(), -5));
        }

        session(['tiket_draft' => $draft]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Data pemesanan berhasil divalidasi.',
                'data' => $draft,
            ]);
        }

        return redirect()->route('tiket.create')->with([
            'success' => 'Data pemesanan tersimpan.',
            'step' => $request->input('step', 2),
        ]);
    }
}
