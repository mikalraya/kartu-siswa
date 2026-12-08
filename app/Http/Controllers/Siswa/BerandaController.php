<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Halaman "Kartu saya": ringkasan isi kartu digital milik siswa yang login. */
class BerandaController extends Controller
{
    public function __invoke(Request $request): View
    {
        $student = $request->user()->studentOrFail()
            ->load(['activeCard', 'grades'])
            ->loadCount(['cvEntries', 'portfolios', 'documents']);

        return view('saya.beranda', [
            'student' => $student,
            'rekap' => $student->gradeSummary(),
        ]);
    }
}
