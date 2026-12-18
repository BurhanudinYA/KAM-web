@extends('layouts.admin', ['title' => $judul ?? 'Halaman Admin'])

@section('content')
    <div class="bg-white rounded-xl border border-stone-200 p-6 text-sm text-slate-600">
        Halaman <span class="font-semibold text-[#0f2447]">{{ $judul }}</span> sedang disiapkan.
    </div>
@endsection
