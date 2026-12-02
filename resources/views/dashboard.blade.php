@extends('layouts.app')

@section('title', 'Dashboard — PT Gopala Kana Rasa')

@section('content')
<div class="space-y-5">
    <div>
        <h1 class="text-2xl font-bold text-slate-800">Dashboard</h1>
    </div>

    <div class="bg-white rounded-lg border border-slate-200 border-t-[3px] border-t-emerald-700 shadow-sm p-6">
        <h2 class="text-base font-semibold text-slate-800">Selamat datang, {{ $user->full_name }}</h2>
        <p class="text-sm text-slate-500 mt-1">
            Anda masuk sebagai <strong class="text-emerald-800">{{ $user->division?->name ?? $user->role?->name }}</strong> ({{ $user->email }}).
        </p>
    </div>
</div>
@endsection
