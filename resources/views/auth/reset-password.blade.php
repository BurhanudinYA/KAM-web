@extends('layouts.auth')

@section('title', 'Reset Kata Sandi')
@section('subtitle', 'Buat kata sandi baru untuk akun kamu')

@section('content')
@if ($errors->any())
    <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-3 text-xs text-red-700">
        <ul class="list-disc pl-4 space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('password.update') }}" method="POST" class="auth-form">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">

    <div>
        <label for="email" class="auth-label">Alamat Email</label>
        <div class="auth-input-wrapper">
            <input type="email" name="email" id="email" value="{{ old('email', $email) }}" required class="auth-input">
        </div>
    </div>

    <div>
        <label for="password" class="auth-label">Kata Sandi Baru</label>
        <div class="auth-input-wrapper">
            <input type="password" name="password" id="password" placeholder="Minimal 8 karakter" required class="auth-input">
        </div>
    </div>

    <div>
        <label for="password_confirmation" class="auth-label">Konfirmasi Kata Sandi Baru</label>
        <div class="auth-input-wrapper">
            <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Ulangi kata sandi baru" required class="auth-input">
        </div>
    </div>

    <button type="submit" class="auth-button">Simpan Kata Sandi</button>
</form>
@endsection

@section('footer_link')
    <a href="{{ route('login') }}" class="auth-footer-link">Kembali ke Masuk</a>
@endsection
