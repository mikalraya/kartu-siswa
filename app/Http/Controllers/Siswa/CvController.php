<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\CvEntry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Isi CV: pendidikan, pengalaman/PKL, organisasi, prestasi, keahlian. */
class CvController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user()->studentOrFail();

        return view('saya.cv', [
            'student' => $student,
            'cv' => $student->cvEntries()->get()->groupBy('type'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $student = $request->user()->studentOrFail();
        $data = $this->validasi($request);

        $student->cvEntries()->create([
            ...$data,
            'sort' => (int) $student->cvEntries()->where('type', $data['type'])->max('sort') + 1,
        ]);

        return back()->with('status', CvEntry::TYPES[$data['type']].' ditambahkan.');
    }

    public function update(Request $request, CvEntry $cvEntry): RedirectResponse
    {
        $this->pastikanMilikSendiri($request, $cvEntry);

        $cvEntry->update($this->validasi($request));

        return back()->with('status', 'Perubahan tersimpan.');
    }

    public function destroy(Request $request, CvEntry $cvEntry): RedirectResponse
    {
        $this->pastikanMilikSendiri($request, $cvEntry);

        $cvEntry->delete();

        return back()->with('status', '"'.$cvEntry->title.'" dihapus.');
    }

    /**
     * @return array{type: string, title: string, subtitle: ?string, period: ?string, description: ?string}
     */
    private function validasi(Request $request): array
    {
        return $request->validate([
            'type' => ['required', Rule::in(array_keys(CvEntry::TYPES))],
            'title' => ['required', 'string', 'max:150'],
            'subtitle' => ['nullable', 'string', 'max:150'],
            'period' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);
    }

    /** Data siswa lain dijawab 404 supaya keberadaannya tidak terbaca. */
    private function pastikanMilikSendiri(Request $request, CvEntry $cvEntry): void
    {
        abort_unless((int) $cvEntry->student_id === $request->user()->studentOrFail()->id, 404);
    }
}
