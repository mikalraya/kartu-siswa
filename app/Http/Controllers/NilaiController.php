<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** Guru & admin mengisi nilai rapor. Siswa tidak punya akses ke sini. */
class NilaiController extends Controller
{
    /** Isi nilai satu mapel untuk satu kelas sekaligus, plus pencarian rapor per siswa. */
    public function index(Request $request): View
    {
        $filter = $request->validate([
            'kelas' => ['nullable', 'string', 'max:50'],
            'semester' => ['nullable', 'integer', 'between:1,'.config('absensi.jumlah_semester')],
            'mapel' => ['nullable', 'string', 'max:100'],
            'cari' => ['nullable', 'string', 'max:100'],
        ]);

        $mapel = $this->namaMapel($filter['mapel'] ?? null);
        $siapIsi = filled($filter['kelas'] ?? null) && filled($filter['semester'] ?? null) && filled($mapel);

        $students = $siapIsi
            ? Student::where('kelas', $filter['kelas'])
                ->with(['grades' => fn ($q) => $q->where('semester', $filter['semester'])->where('subject', $mapel)])
                ->orderBy('name')
                ->get()
            : collect();

        $cari = trim((string) ($filter['cari'] ?? ''));
        $hasilCari = $cari === '' ? collect() : Student::query()
            ->where(fn ($q) => $q->where('name', 'like', "%{$cari}%")->orWhere('nis', 'like', "%{$cari}%"))
            ->orderBy('name')
            ->limit(20)
            ->get();

        return view('nilai.index', [
            'filter' => [...$filter, 'mapel' => $mapel],
            'siapIsi' => $siapIsi,
            'students' => $students,
            'cari' => $cari,
            'hasilCari' => $hasilCari,
            'daftarKelas' => Student::whereNotNull('kelas')->distinct()->orderBy('kelas')->pluck('kelas'),
            'daftarMapel' => Grade::distinct()->orderBy('subject')->pluck('subject'),
        ]);
    }

    /**
     * Simpan nilai beberapa siswa untuk satu mapel & semester. Kolom nilai yang dikosongkan tidak diubah.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'semester' => ['required', 'integer', 'between:1,'.config('absensi.jumlah_semester')],
            'mapel' => ['required', 'string', 'max:100'],
            'nilai' => ['required', 'array'],
            'nilai.*.score' => ['nullable', 'integer', 'between:0,100'],
            'nilai.*.description' => ['nullable', 'string', 'max:500'],
        ], [
            'nilai.*.score.between' => 'Nilai harus antara 0 dan 100.',
            'nilai.*.score.integer' => 'Nilai harus berupa angka bulat.',
        ]);

        $mapel = $this->namaMapel($data['mapel']);
        $isian = collect($data['nilai'])->filter(fn (array $baris) => filled($baris['score'] ?? null));
        $siswaAda = Student::whereIn('id', $isian->keys())->pluck('id');

        DB::transaction(function () use ($isian, $siswaAda, $data, $mapel, $request) {
            foreach ($isian->only($siswaAda->all()) as $studentId => $baris) {
                Grade::updateOrCreate(
                    ['student_id' => $studentId, 'semester' => $data['semester'], 'subject' => $mapel],
                    ['score' => $baris['score'], 'description' => $baris['description'] ?? null, 'entered_by' => $request->user()->id],
                );
            }
        });

        $jumlah = $isian->only($siswaAda->all())->count();

        return back()->with('status', "{$jumlah} nilai {$mapel} semester {$data['semester']} tersimpan.");
    }

    /** Rapor lengkap satu siswa. */
    public function show(Student $student): View
    {
        $student->load('grades.enteredBy');

        return view('nilai.show', [
            'student' => $student,
            'rekap' => $student->gradeSummary(),
            'daftarMapel' => Grade::distinct()->orderBy('subject')->pluck('subject'),
        ]);
    }

    public function destroy(Grade $grade): RedirectResponse
    {
        $grade->delete();

        return back()->with('status', "Nilai {$grade->subject} semester {$grade->semester} dihapus.");
    }

    /**
     * Rapikan nama mapel dan pakai ejaan yang sudah ada ("matematika" -> "Matematika"),
     * supaya satu mapel tidak tercatat dua kali dengan huruf berbeda.
     */
    private function namaMapel(?string $mapel): ?string
    {
        $mapel = preg_replace('/\s+/', ' ', trim((string) $mapel));

        if ($mapel === '') {
            return null;
        }

        return Grade::whereRaw('LOWER(subject) = ?', [mb_strtolower($mapel)])->value('subject') ?? $mapel;
    }
}
