{{-- Kolom isian portofolio. Variabel: $portfolio (Portfolio|null), $prefix (untuk id unik label) --}}
<div class="form-grid">
    <div class="field wide">
        <label for="{{ $prefix }}-title">Judul</label>
        <input id="{{ $prefix }}-title" type="text" name="title" value="{{ $portfolio?->title ?? old('title') }}" required maxlength="150">
    </div>
    <div class="field">
        <label for="{{ $prefix }}-category">Kategori</label>
        <input id="{{ $prefix }}-category" type="text" name="category" value="{{ $portfolio?->category ?? old('category') }}" maxlength="50" placeholder="contoh: Aplikasi web, Desain, Video">
    </div>
    <div class="field">
        <label for="{{ $prefix }}-year">Tahun</label>
        <input id="{{ $prefix }}-year" type="text" name="year" value="{{ $portfolio?->year ?? old('year') }}" inputmode="numeric" maxlength="4" placeholder="2026">
    </div>
    <div class="field wide">
        <label for="{{ $prefix }}-url">Link proyek</label>
        <input id="{{ $prefix }}-url" type="url" name="url" value="{{ $portfolio?->url ?? old('url') }}" maxlength="255" placeholder="https://github.com/...">
    </div>
    <div class="field wide">
        <label for="{{ $prefix }}-description">Keterangan</label>
        <textarea id="{{ $prefix }}-description" name="description" maxlength="1000">{{ $portfolio?->description ?? old('description') }}</textarea>
    </div>
    <div class="field wide">
        <label for="{{ $prefix }}-image">Gambar</label>
        <input id="{{ $prefix }}-image" type="file" name="image" accept="image/jpeg,image/png,image/webp" aria-describedby="{{ $prefix }}-image-hint">
        <div class="hint" id="{{ $prefix }}-image-hint">JPG, PNG, atau WebP, maksimal 2 MB.</div>
        @if ($portfolio?->image_path)
            <label class="check"><input type="checkbox" name="hapus_gambar" value="1"> Hapus gambar sekarang</label>
        @endif
    </div>
</div>
