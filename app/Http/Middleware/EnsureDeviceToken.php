<?php

namespace App\Http\Middleware;

use App\Models\Device;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Melindungi endpoint API untuk alat pembaca (ESP32, dsb).
 * Alat mengirim header:  Authorization: Bearer <token-alat>
 */
class EnsureDeviceToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $device = Device::findByToken($request->bearerToken());

        if (! $device) {
            return response()->json(['ok' => false, 'pesan' => 'Token alat tidak valid.'], 401);
        }

        $device->forceFill(['last_seen_at' => now()])->save();
        $request->attributes->set('device', $device);

        return $next($request);
    }
}
