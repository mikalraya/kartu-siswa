<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PortofolioController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user()->studentOrFail();

        return view('saya.portofolio', [
            'student' => $student,
            'portfolios' => $student->portfolios()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $student = $request->user()->studentOrFail();
        $data = $this->validasi($request);

        $student->portfolios()->create([
            ...collect($data)->except(['image', 'hapus_gambar'])->all(),
            'image_path' => $request->file('image')?->store('portofolio', 'public'),
            'sort' => (int) $student->portfolios()->max('sort') + 1,
        ]);

        return back()->with('status', 'Portofolio ditambahkan.');
    }

    public function update(Request $request, Portfolio $portfolio): RedirectResponse
    {
        $this->pastikanMilikSendiri($request, $portfolio);
        $data = $this->validasi($request);

        if ($request->hasFile('image') || $request->boolean('hapus_gambar')) {
            if ($portfolio->image_path) {
                Storage::disk('public')->delete($portfolio->image_path);
            }

            $portfolio->image_path = $request->file('image')?->store('portofolio', 'public');
        }

        $portfolio->fill(collect($data)->except(['image', 'hapus_gambar'])->all())->save();

        return back()->with('status', 'Perubahan tersimpan.');
    }

    public function destroy(Request $request, Portfolio $portfolio): RedirectResponse
    {
        $this->pastikanMilikSendiri($request, $portfolio);

        if ($portfolio->image_path) {
            Storage::disk('public')->delete($portfolio->image_path);
        }

        $portfolio->delete();

        return back()->with('status', '"'.$portfolio->title.'" dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validasi(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:1000'],
            'url' => ['nullable', 'url:http,https', 'max:255'],
            'year' => ['nullable', 'digits:4'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_gambar' => ['boolean'],
        ]);
    }

    private function pastikanMilikSendiri(Request $request, Portfolio $portfolio): void
    {
        abort_unless((int) $portfolio->student_id === $request->user()->studentOrFail()->id, 404);
    }
}
