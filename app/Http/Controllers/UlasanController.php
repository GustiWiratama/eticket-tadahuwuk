<?php

namespace App\Http\Controllers;

use App\Models\Ulasan;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pengunjung' => 'required|string|max:100',
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string',
        ]);

        Ulasan::create($validated);

        return redirect()->to(url()->previous() . '#testimoni')
        ->with('success', 'Terima kasih! Testimoni kamu berhasil dikirim.');
    }
}
