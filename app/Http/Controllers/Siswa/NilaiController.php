<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Rapor milik siswa sendiri, satu semester per tampilan. Hanya bisa dilihat; guru dan admin yang mengisi. */
class NilaiController extends Controller
{
    public function __invoke(Request $request): View
    {
        $student = $request->user()->studentOrFail()->load('grades');
        $rekap = $student->gradeSummary();

        // Semester yang dipilih lewat ?semester=, atau semester terakhir yang sudah ada nilainya.
        $semester = $request->integer('semester');
        $dipilih = $rekap->get($semester) ?? $rekap->last();
        $sebelumnya = $dipilih ? $rekap->filter(fn (array $s) => $s['semester'] < $dipilih['semester'])->last() : null;

        return view('saya.nilai', [
            'student' => $student,
            'rekap' => $rekap,
            'dipilih' => $dipilih,
            'sebelumnya' => $sebelumnya,
        ]);
    }
}
