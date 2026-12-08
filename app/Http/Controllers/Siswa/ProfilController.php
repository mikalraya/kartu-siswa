<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Siswa mengubah data dirinya sendiri: tampilan kartu publik dan data pribadi.
 * NIS, nama resmi, kelas, jurusan, dan angkatan hanya bisa diubah admin, dan nilai hanya oleh guru/admin.
 */
class ProfilController extends Controller
{
    /** Kolom yang boleh diisi siswa sendiri. */
    private const KOLOM_SISWA = [
        'headline', 'bio', 'email', 'phone', 'address', 'birth_date', 'parent_name', 'parent_phone',
    ];

    public function edit(Request $request): View
    {
        return view('saya.profil', ['student' => $request->user()->studentOrFail()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $student = $request->user()->studentOrFail();

        $data = $request->validate([
            'headline' => ['nullable', 'string', 'max:120'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'parent_name' => ['nullable', 'string', 'max:150'],
            'parent_phone' => ['nullable', 'string', 'max:30'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_foto' => ['boolean'],
            'is_public' => ['boolean'],
            'show_grades' => ['boolean'],
        ], [
            'birth_date.date' => 'Tanggal lahir tidak valid.',
            'birth_date.before' => 'Tanggal lahir harus sebelum hari ini.',
            'email.email' => 'Format email belum benar.',
            'photo.image' => 'Foto harus berupa gambar JPG, PNG, atau WebP.',
            'photo.mimes' => 'Foto harus berupa gambar JPG, PNG, atau WebP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        if ($request->hasFile('photo') || $request->boolean('hapus_foto')) {
            if ($student->photo_path) {
                Storage::disk('public')->delete($student->photo_path);
            }

            $student->photo_path = $request->hasFile('photo')
                ? $request->file('photo')->store('foto', 'public')
                : null;
        }

        $student->fill([
            ...collect($data)->only(self::KOLOM_SISWA)->all(),
            'is_public' => $request->boolean('is_public'),
            'show_grades' => $request->boolean('show_grades'),
        ])->save();

        return redirect()->route('saya.beranda')->with('status', 'Profil tersimpan.');
    }
}
