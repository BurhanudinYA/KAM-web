@extends('layouts.auth')

@section('title', 'Lupa Kata Sandi')
@section('subtitle', 'Masukkan email untuk reset kata sandi')

@section('content')
@if (session('status'))
    <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 p-3 text-xs text-emerald-700">
        {{ session('status') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-3 text-xs text-red-700">
        {{ $errors->first() }}
    </div>
@endif

<form action="{{ route('password.email') }}" method="POST" class="auth-form-login">
    @csrf
    <div>
        <label for="email" class="auth-label">Alamat Email</label>
        <div class="auth-input-wrapper">
            <span class="auth-input-icon">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                </svg>
            </span>
            <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="nama@gmail.com" required class="auth-input">
        </div>
    </div>

    <button type="submit" class="auth-button">Kirim Tautan Reset</button>
</form>
@endsection

@section('footer_link')
    Ingat kata sandi?
    <a href="{{ route('login') }}" class="auth-footer-link">Kembali ke Masuk</a>
@endsection
