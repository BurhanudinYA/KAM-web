@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')

@if (session('status'))
    <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 p-3 text-xs text-emerald-700">
        {{ session('status') }}
    </div>
@endif

<label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }} class="rounded border-slate-300">
    <span>Ingat saya</span>
</label>

@if ($errors->any())
    <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-3 text-xs text-red-700">
        {{ $errors->first() }}
    </div>
@endif

<form action="{{ route('login.post') }}" method="POST" class="auth-form-login">
    @csrf
    <div>
        <label for="email" class="auth-label">Email atau Username</label>
        <div class="auth-input-wrapper">
            <span class="auth-input-icon">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                </svg>
            </span>
            <input type="text" name="email" id="email" value="{{ old('email') }}" placeholder="email atau username" required class="auth-input">
        </div>
    </div>

    <div>
        <label for="password" class="auth-label">Kata Sandi</label>
        <div class="auth-input-wrapper">
            <span class="auth-input-icon">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                </svg>
            </span>
            <input type="password" name="password" id="password" placeholder="••••••••" required class="auth-input">
        </div>
        <div class="flex justify-end mt-2">
            <a href="{{ route('password.request') }}" class="auth-forgot-link">Lupa Kata Sandi?</a>
        </div>
    </div>

    <button type="submit" class="auth-button">Masuk</button>
</form>
@endsection

@section('footer_link')
    Belum Mempunyai Akun ?
    <a href="{{ route('register') }}" class="auth-footer-link">Daftar</a>
@endsection
