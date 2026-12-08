@extends('layouts.app')

@section('title', 'Ganti password')

@section('content')
    <div class="page-head">
        <div class="page-head-text">
            <h1>Ganti password</h1>
            <p class="lead">Ganti password awal dari tata usaha dengan password milikmu sendiri. Jangan beri tahu siapa pun.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('saya.password.update') }}" class="panel panel-pad narrow">
        @csrf
        @method('PUT')
        <div class="field">
            <label for="current_password">Password lama</label>
            <input id="current_password" type="password" name="current_password" required autocomplete="current-password"
                   @error('current_password') aria-invalid="true" aria-describedby="current_password-error" @enderror>
            @error('current_password') <div class="error" id="current_password-error">{{ $message }}</div> @enderror
        </div>
        <div class="field">
            <label for="password">Password baru</label>
            <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password"
                   aria-describedby="password-hint @error('password') password-error @enderror" @error('password') aria-invalid="true" @enderror>
            <div class="hint" id="password-hint">Minimal 8 karakter.</div>
            @error('password') <div class="error" id="password-error">{{ $message }}</div> @enderror
        </div>
        <div class="field">
            <label for="password_confirmation">Ulangi password baru</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
        </div>
        <button class="btn" type="submit">Ganti password</button>
    </form>
@endsection
