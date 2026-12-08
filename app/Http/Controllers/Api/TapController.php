<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Card;
use App\Services\AbsensiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TapController extends Controller
{
    public function __invoke(Request $request, AbsensiService $absensi): JsonResponse
    {
        $data = $request->validate([
            'uid' => ['nullable', 'string', 'max:64', 'required_without:token'],
            'token' => ['nullable', 'string', 'max:64'],
        ]);

        $card = Card::findAktif($data['uid'] ?? null, $data['token'] ?? null);

        if (! $card) {
            return response()->json([
                'ok' => false,
                'jenis' => 'tidak_dikenal',
                'pesan' => 'Kartu tidak terdaftar atau sudah nonaktif.',
            ], 404);
        }

        $device = $request->attributes->get('device');

        return response()->json($absensi->tap($card, 'alat:'.$device->name));
    }
}
