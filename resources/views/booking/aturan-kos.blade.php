@extends('layouts.kos')

@section('title', 'Aturan Kos')

@section('content')
<div class="kos-card">
    <h1 class="kos-title">Aturan Kos</h1>
    <p class="kos-subtitle">Ketentuan umum penghuni selama masa sewa berlangsung.</p>

    <ul class="kos-list">
        @foreach ($rules as $rule)
            <li>{{ $rule }}</li>
        @endforeach
    </ul>
</div>
@endsection