<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Services\AbsensiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Halaman scan absen lewat HP Android (Chrome + Web NFC).
 * Guru membuka halaman ini, siswa menempelkan kartu ke belakang HP.
 */
class ScanController extends Controller
{
    public function show(): View
    {
        return view('scan');
    }

    public function store(Request $request, AbsensiService $absensi): JsonResponse
    {
        $data = $request->validate([
            'uid' => ['nullable', 'string', 'max:64'],
            'url' => ['nullable', 'string', 'max:255'],   // isi record URL di kartu (kalau ada)
            'token' => ['nullable', 'string', 'max:64'],  // input manual
        ]);

        $token = $data['token'] ?? Card::tokenFromUrl($data['url'] ?? null);
        $card = Card::findAktif($data['uid'] ?? null, $token);

        if (! $card) {
            return response()->json([
                'ok' => false,
                'jenis' => 'tidak_dikenal',
                'pesan' => 'Kartu belum terdaftar atau sudah nonaktif.',
            ], 404);
        }

        return response()->json($absensi->tap($card, 'web:'.$request->user()->name));
    }
}
