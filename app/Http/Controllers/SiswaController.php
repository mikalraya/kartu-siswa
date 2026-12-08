<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Admin menambah/mengubah data siswa dan membuatkan akun login siswa. */
class SiswaController extends Controller
{
    public function create(): View
    {
        return view('siswa.form', ['student' => new Student]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        $password = $this->passwordAwal();

        $student = DB::transaction(function () use ($data, $password) {
            $user = User::create(['name' => $data['name'], 'password' => $password, 'role' => User::SISWA]);

            return Student::create([...$data, 'user_id' => $user->id]);
        });

        return redirect()->route('siswa.edit', $student)->with('status', $this->pesanAkun($student, $password));
    }

    public function edit(Student $student): View
    {
        return view('siswa.form', ['student' => $student->load('user')]);
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $data = $this->validasi($request, $student);

        DB::transaction(function () use ($student, $data) {
            $student->update($data);
            $student->user?->update(['name' => $data['name']]);
        });

        return redirect()->route('siswa.edit', $student)->with('status', 'Data '.$student->name.' tersimpan.');
    }

    /** Buat akun kalau belum ada, atau ganti password yang lupa. Password baru hanya ditampilkan sekali. */
    public function resetPassword(Student $student): RedirectResponse
    {
        $password = $this->passwordAwal();

        DB::transaction(function () use ($student, $password) {
            if ($student->user) {
                $student->user->update(['password' => $password]);

                return;
            }

            $user = User::create(['name' => $student->name, 'password' => $password, 'role' => User::SISWA]);
            $student->update(['user_id' => $user->id]);
        });

        return back()->with('status', $this->pesanAkun($student, $password));
    }

    /**
     * @return array<string, mixed>
     */
    private function validasi(Request $request, ?Student $student = null): array
    {
        return $request->validate([
            'nis' => ['required', 'string', 'max:30', Rule::unique('students', 'nis')->ignore($student)],
            'name' => ['required', 'string', 'max:150'],
            'kelas' => ['nullable', 'string', 'max:50'],
            'jurusan' => ['nullable', 'string', 'max:100'],
            'angkatan' => ['nullable', 'string', 'max:10'],
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'birth_date' => ['nullable', 'date'],
            'address' => ['nullable', 'string', 'max:500'],
            'parent_name' => ['nullable', 'string', 'max:150'],
            'parent_phone' => ['nullable', 'string', 'max:30'],
        ], [
            'nis.unique' => 'NIS ini sudah dipakai siswa lain.',
        ]);
    }

    /** Huruf & angka saja, tanpa huruf yang mirip (0/O, 1/l), supaya mudah dibacakan ke siswa. */
    private function passwordAwal(): string
    {
        return collect(range(1, 8))
            ->map(fn () => Str::of('abcdefghjkmnpqrstuvwxyz23456789')->substr(random_int(0, 30), 1))
            ->implode('');
    }

    private function pesanAkun(Student $student, string $password): string
    {
        return "Akun {$student->name}: masuk dengan NIS {$student->nis}, password awal {$password}. "
            .'Catat sekarang, password ini tidak ditampilkan lagi. Minta siswa menggantinya setelah masuk.';
    }
}
