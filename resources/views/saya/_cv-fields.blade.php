{{-- Kolom isian CV. Variabel: $entry (CvEntry|null), $prefix (untuk id unik label) --}}
<div class="form-grid">
    <div class="field">
        <label for="{{ $prefix }}-type">Jenis</label>
        <select id="{{ $prefix }}-type" name="type" required>
            @foreach (\App\Models\CvEntry::TYPES as $type => $label)
                <option value="{{ $type }}" @selected(($entry?->type ?? old('type')) === $type)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="field">
        <label for="{{ $prefix }}-title">Judul</label>
        <input id="{{ $prefix }}-title" type="text" name="title" value="{{ $entry?->title ?? old('title') }}" required maxlength="150" placeholder="contoh: PKL Web Developer / Laravel">
    </div>
    <div class="field">
        <label for="{{ $prefix }}-subtitle">Tempat / penyelenggara</label>
        <input id="{{ $prefix }}-subtitle" type="text" name="subtitle" value="{{ $entry?->subtitle ?? old('subtitle') }}" maxlength="150">
    </div>
    <div class="field">
        <label for="{{ $prefix }}-period">Periode</label>
        <input id="{{ $prefix }}-period" type="text" name="period" value="{{ $entry?->period ?? old('period') }}" maxlength="50" placeholder="contoh: Jul sampai Des 2026">
    </div>
    <div class="field wide">
        <label for="{{ $prefix }}-description">Keterangan</label>
        <textarea id="{{ $prefix }}-description" name="description" maxlength="1000">{{ $entry?->description ?? old('description') }}</textarea>
    </div>
</div>
