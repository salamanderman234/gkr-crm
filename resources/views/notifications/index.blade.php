@extends('layouts.app')

@section('title', 'Notifikasi Internal — PT Gopala Kana Rasa')

@section('content')
<div class="space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Notifikasi Internal</h1>
        @if($unreadCount > 0)
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2 rounded bg-emerald-800 hover:bg-emerald-900 text-white text-sm font-semibold shadow-sm transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Tandai Semua Dibaca ({{ $unreadCount }})</span>
                </button>
            </form>
        @endif
    </div>

    <div class="bg-white rounded-md border border-slate-200 shadow-sm">
        <div class="p-3 sm:p-4 space-y-4">
            <div class="flex flex-wrap gap-1.5 pb-3 border-b border-slate-200">
                @foreach(['all' => 'Semua', 'unread' => 'Belum Dibaca', 'read' => 'Sudah Dibaca'] as $k => $label)
                    <a href="{{ route('notifications.index', array_filter(['status' => $k, 'q' => $q, 'per_page' => $perPage])) }}"
                       class="px-3 py-1.5 rounded text-xs font-semibold transition {{ $status === $k ? 'bg-emerald-800 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <div class="divide-y divide-slate-100 border border-slate-200 rounded overflow-hidden">
                @forelse($notifications as $n)
                    <div class="flex items-start justify-between gap-4 p-4 {{ !$n->is_read ? 'bg-emerald-50/40' : 'bg-white' }} hover:bg-slate-50 transition">
                        <div class="flex items-start gap-3 min-w-0">
                            <span class="mt-1.5 w-2.5 h-2.5 rounded-full shrink-0 {{ !$n->is_read ? 'bg-emerald-600' : 'bg-slate-200' }}"></span>
                            <div class="min-w-0">
                                <div class="text-sm {{ !$n->is_read ? 'font-bold text-slate-900' : 'font-medium text-slate-700' }}">{{ $n->title }}</div>
                                <p class="text-xs text-slate-600 mt-1">{{ $n->message }}</p>
                                <div class="text-[11px] text-slate-400 mt-1.5">{{ $n->created_at?->format('d M Y H:i') }}</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            @if(!$n->is_read)
                                <form method="POST" action="{{ route('notifications.read', $n) }}">
                                    @csrf
                                    <input type="hidden" name="stay" value="1">
                                    <button type="submit"
                                            class="px-2.5 py-1 rounded border border-emerald-700 text-xs font-semibold text-emerald-800 hover:bg-emerald-50 transition">
                                        Tandai Dibaca
                                    </button>
                                </form>
                            @endif
                            @if($n->order_id)
                                <form method="POST" action="{{ route('notifications.read', $n) }}">
                                    @csrf
                                    <button type="submit"
                                            class="px-2.5 py-1 rounded bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-semibold transition">
                                        Buka
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-sm text-slate-500">Belum ada notifikasi.</div>
                @endforelse
            </div>

            @include('partials.pagination', ['paginator' => $notifications])
        </div>
    </div>
</div>
@endsection
