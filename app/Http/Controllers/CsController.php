<?php

namespace App\Http\Controllers;

use App\Models\CsReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CsController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pesan' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'pesan.required' => 'Tuliskan laporan atau pertanyaan Anda.',
            'pesan.min' => 'Pesan minimal 5 karakter.',
        ]);

        $user = $request->user();

        CsReport::create([
            'user_id' => $user?->id,
            'pengirim' => $user ? $user->name : 'Anonim',
            'pesan' => trim($validated['pesan']),
            'status' => 'menunggu',
        ]);

        return back()->with('success', 'Laporan Anda berhasil dikirim ke tim Admin CS.');
    }
}
