<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Document;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Halaman publik yang terbuka saat kartu di-tap dengan HP mana pun.
 * Hanya menampilkan data yang aman untuk publik (tidak ada NIK, alamat, nomor HP, nilai, absensi).
 */
class ProfilController extends Controller
{
    public function show(string $token): View|Response
    {
        $card = $this->kartu($token);

        if ($card->status !== Card::AKTIF || ! $card->student->is_public) {
            return response()->view('profil.nonaktif', ['card' => $card], 410);
        }

        $student = $card->student->load([
            'cvEntries',
            'portfolios',
            'documents' => fn ($q) => $q->where('is_public', true)->latest(),
        ]);

        $cv = $student->cvEntries->groupBy('type');

        // Rekap nilai hanya tampil kalau siswa sendiri yang memilih menampilkannya.
        $rekap = $student->show_grades ? $student->load('grades')->gradeSummary() : collect();

        return view('profil.show', compact('card', 'student', 'cv', 'rekap'));
    }

    /** Buka PDF yang ditandai publik. File disimpan di disk privat, jadi tidak bisa diakses langsung. */
    public function dokumen(string $token, Document $document): StreamedResponse
    {
        $card = $this->kartu($token);

        abort_unless(
            $card->status === Card::AKTIF
            && $card->student->is_public
            && (int) $document->student_id === (int) $card->student_id
            && $document->is_public
            && Storage::disk('local')->exists($document->file_path),
            404
        );

        return Storage::disk('local')->response(
            $document->file_path,
            Str::slug($document->title).'.pdf',
            ['Content-Type' => 'application/pdf'],
        );
    }

    /** File kontak (.vcf) supaya profil bisa disimpan ke kontak HP. */
    public function vcard(string $token): Response
    {
        $card = $this->kartu($token);
        abort_unless($card->status === Card::AKTIF && $card->student->is_public, 404);

        $s = $card->student;
        $esc = fn (?string $v) => str_replace([',', ';', "\n"], ['\,', '\;', '\n'], (string) $v);

        $baris = array_filter([
            'BEGIN:VCARD',
            'VERSION:3.0',
            'N:'.$esc($s->name).';;;;',
            'FN:'.$esc($s->name),
            'ORG:'.$esc(config('absensi.nama_sekolah')),
            $s->headline ? 'TITLE:'.$esc($s->headline) : null,
            $s->email ? 'EMAIL;TYPE=INTERNET:'.$s->email : null,
            'URL:'.$card->profileUrl(),
            'END:VCARD',
        ]);

        return response(implode("\r\n", $baris)."\r\n", 200, [
            'Content-Type' => 'text/vcard; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="'.Str::slug($s->name).'.vcf"',
        ]);
    }

    private function kartu(string $token): Card
    {
        return Card::with('student')->where('token', $token)->firstOrFail();
    }
}
