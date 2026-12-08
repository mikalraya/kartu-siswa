<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $request->validate(['tanggal' => ['nullable', 'date']]);

        $tanggal = $request->filled('tanggal')
            ? Carbon::parse($request->input('tanggal'))
            : today();

        $absen = Attendance::with('student')
            ->where('date', $tanggal->toDateString())
            ->orderByDesc('check_in_at')
            ->get();

        $totalSiswa = Student::count();

        $belumDatang = Student::whereNotIn('id', $absen->pluck('student_id'))
            ->orderBy('kelas')
            ->orderBy('name')
            ->get();

        $stat = [
            'Siswa' => $totalSiswa,
            'Sudah datang' => $absen->count(),
            'Terlambat' => $absen->where('status', 'terlambat')->count(),
            'Sudah pulang' => $absen->whereNotNull('check_out_at')->count(),
            'Belum datang' => $belumDatang->count(),
        ];

        return view('dashboard', compact('tanggal', 'absen', 'stat', 'belumDatang'));
    }
}
