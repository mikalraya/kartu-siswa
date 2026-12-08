<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Kelola kartu NFC siswa (khusus admin). */
class KartuController extends Controller
{
    public function index(Request $request): View
    {
        $cari = trim((string) $request->input('cari'));

        $students = Student::with('activeCard')
            ->when($cari, fn ($q) => $q->where(fn ($q) => $q
                ->where('name', 'like', "%{$cari}%")
                ->orWhere('nis', 'like', "%{$cari}%")
                ->orWhere('kelas', 'like', "%{$cari}%")))
            ->orderBy('kelas')
            ->orderBy('name')
            ->paginate(30)
            ->withQueryString();

        return view('kartu.index', compact('students', 'cari'));
    }

    /** Halaman daftar/ganti kartu: baca UID lalu tulis link profil ke chip. */
    public function create(Student $student): View
    {
        $token = Card::generateToken();
        $url = rtrim(config('absensi.base_url'), '/').'/p/'.$token;

        return view('kartu.daftar', compact('student', 'token', 'url'));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'token' => ['required', 'alpha_num', 'between:6,40', Rule::unique('cards', 'token')],
            'uid' => ['nullable', 'string', 'max:64'],
        ]);

        $uid = Card::normalizeUid($data['uid'] ?? null);

        // Kartu fisik ini masih aktif dipakai siswa lain?
        if ($uid) {
            $dipakai = Card::aktif()->with('student')
                ->where('uid', $uid)
                ->where('student_id', '!=', $data['student_id'])
                ->first();

            if ($dipakai) {
                return response()->json([
                    'ok' => false,
                    'pesan' => "Kartu ini masih aktif atas nama {$dipakai->student->name}. Nonaktifkan dulu kartunya.",
                ], 422);
            }
        }

        $card = DB::transaction(function () use ($data, $uid) {
            // Kartu lama siswa ini otomatis nonaktif.
            Card::where('student_id', $data['student_id'])
                ->where('status', Card::AKTIF)
                ->update(['status' => Card::NONAKTIF]);

            // Kartu fisik yang dipakai ulang: lepaskan UID dari catatan lama.
            if ($uid) {
                Card::where('uid', $uid)->update(['uid' => null]);
            }

            return Card::create([
                'student_id' => $data['student_id'],
                'uid' => $uid,
                'token' => $data['token'],
                'status' => Card::AKTIF,
                'registered_at' => now(),
            ]);
        });

        return response()->json([
            'ok' => true,
            'pesan' => 'Kartu terdaftar untuk '.$card->student->name.'.',
            'url' => $card->profileUrl(),
        ]);
    }

    public function status(Request $request, Card $card): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in([Card::HILANG, Card::NONAKTIF])],
        ]);

        $card->update(['status' => $data['status']]);

        return back()->with('status', "Kartu {$card->student->name} sekarang berstatus {$data['status']}.");
    }
}
