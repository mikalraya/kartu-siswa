<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Dokumen PDF siswa (sertifikat, surat PKL, dll). File disimpan di disk privat. */
class DokumenController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user()->studentOrFail();

        return view('saya.dokumen', [
            'student' => $student,
            'documents' => $student->documents()->latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $student = $request->user()->studentOrFail();

        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'file' => ['required', 'file', 'mimes:pdf', 'max:5120'],
            'is_public' => ['boolean'],
        ]);

        $student->documents()->create([
            'title' => $data['title'],
            'file_path' => $request->file('file')->store('dokumen/'.$student->id, 'local'),
            'size' => $request->file('file')->getSize(),
            'is_public' => $request->boolean('is_public'),
        ]);

        return back()->with('status', 'Dokumen diunggah.');
    }

    /** Siswa bisa membuka semua dokumennya sendiri, termasuk yang privat. */
    public function show(Request $request, Document $document): StreamedResponse
    {
        $this->pastikanMilikSendiri($request, $document);
        abort_unless(Storage::disk('local')->exists($document->file_path), 404);

        return Storage::disk('local')->response(
            $document->file_path,
            Str::slug($document->title).'.pdf',
            ['Content-Type' => 'application/pdf'],
        );
    }

    public function update(Request $request, Document $document): RedirectResponse
    {
        $this->pastikanMilikSendiri($request, $document);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'is_public' => ['boolean'],
        ]);

        $document->update([
            'title' => $data['title'],
            'is_public' => $request->boolean('is_public'),
        ]);

        return back()->with('status', 'Perubahan tersimpan.');
    }

    public function destroy(Request $request, Document $document): RedirectResponse
    {
        $this->pastikanMilikSendiri($request, $document);

        Storage::disk('local')->delete($document->file_path);
        $document->delete();

        return back()->with('status', '"'.$document->title.'" dihapus.');
    }

    private function pastikanMilikSendiri(Request $request, Document $document): void
    {
        abort_unless((int) $document->student_id === $request->user()->studentOrFail()->id, 404);
    }
}
