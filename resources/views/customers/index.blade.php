@extends('layouts.app')

@section('title', 'Data Pelanggan — PT Gopala Kana Rasa')

@section('content')
<div class="space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Data Pelanggan</h1>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('customers.create') }}"
               class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2 rounded bg-emerald-800 hover:bg-emerald-900 text-white text-sm font-semibold shadow-sm transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>
                </svg>
                <span>Tambah Pelanggan</span>
            </a>
        @endif
    </div>

    <!-- SB Admin Style Card -->
    <div class="bg-white rounded-md border border-slate-200 shadow-sm">
        <div class="p-3 sm:p-4 space-y-4">
            <!-- Segment Filter Tabs -->
            <div class="flex flex-wrap items-center gap-1.5 pb-3 border-b border-slate-200">
                <span class="text-sm font-medium text-slate-600 mr-1">Filter:</span>
                @php
                    $segments = [
                        '' => 'Semua Segmen',
                        'Maklon Reguler' => 'Maklon Reguler',
                        'OEM / Brand Besar' => 'OEM / Brand Besar',
                        'UMKM / Reseller' => 'UMKM / Reseller',
                        'VIP / Prioritas' => 'VIP / Prioritas',
                        'Prospek Baru' => 'Prospek Baru',
                    ];
                @endphp
                @foreach($segments as $k => $v)
                    <a href="{{ route('customers.index', array_filter(['segment' => $k, 'q' => $q, 'per_page' => $perPage])) }}"
                       class="px-3 py-1.5 rounded text-xs font-semibold transition {{ $segment === $k ? 'bg-emerald-800 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        {{ $v }}
                    </a>
                @endforeach
            </div>

            <!-- SB Admin DataTables Toolbar -->
            <form method="GET" action="{{ route('customers.index') }}"
                  class="flex flex-col md:flex-row md:items-center justify-between gap-3 text-sm text-slate-600">
                <input type="hidden" name="segment" value="{{ $segment }}">
                <div class="flex items-center gap-2">
                    <span>Tampilkan</span>
                    <select name="per_page" onchange="this.form.submit()"
                            class="rounded border border-slate-300 bg-white px-2.5 py-1.5 text-sm text-slate-700 focus:border-emerald-700 focus:outline-none">
                        @foreach([10, 25, 50] as $opt)
                            <option value="{{ $opt }}" {{ $perPage === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                        @endforeach
                    </select>
                    <span>data</span>
                </div>

                <div class="flex items-center gap-2 w-full md:w-auto">
                    <label for="q" class="text-sm font-medium text-slate-600 shrink-0">Cari:</label>
                    <input id="q" type="text" name="q" value="{{ $q }}"
                           placeholder="Nama, brand, atau WhatsApp..."
                           class="flex-1 min-w-0 md:w-80 rounded border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:border-emerald-700 focus:outline-none">
                    @if($q !== '')
                        <a href="{{ route('customers.index', array_filter(['segment' => $segment, 'per_page' => $perPage])) }}"
                           class="shrink-0 px-3 py-1.5 rounded border border-slate-300 text-sm text-slate-600 hover:bg-slate-100 transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <!-- SB Admin Bordered Table -->
            <div class="overflow-x-auto border border-slate-200 rounded">
                <table class="w-full text-sm text-left border-separate border-spacing-0">
                    <thead class="bg-slate-50 text-xs uppercase font-bold text-slate-600">
                        <tr>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 w-12 text-center whitespace-nowrap border-b-2 border-r border-slate-200">No</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 min-w-[180px] border-b-2 border-r border-slate-200">Nama / Brand</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b-2 border-r border-slate-200">Segmen</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b-2 border-r border-slate-200">WhatsApp</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 text-center whitespace-nowrap border-b-2 border-r border-slate-200">Order</th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 w-16 text-center whitespace-nowrap border-b-2 border-slate-200">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $index => $c)
                            <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-emerald-50/30">
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-center text-slate-500 tabular-nums whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $customers->firstItem() + $index }}</td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                    <div class="font-semibold text-slate-900">{{ $c->name }}</div>
                                    @if($c->company_brand)
                                        <div class="text-xs text-slate-500">{{ $c->company_brand }}</div>
                                    @endif
                                </td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                    @if($c->segment)
                                        <span class="inline-flex px-2 py-0.5 rounded text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">{{ $c->segment }}</span>
                                    @else
                                        <span class="text-xs text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 tabular-nums text-emerald-800 font-medium whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $c->whatsapp_number }}</td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-center tabular-nums font-semibold text-slate-700 whitespace-nowrap border-b border-r border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">{{ $c->orders_count }}</td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-center whitespace-nowrap border-b border-slate-200 {{ $loop->last ? 'border-b-0' : '' }}">
                                    <button type="button"
                                            onclick="toggleActionMenu('action-menu-{{ $c->id }}', this, event)"
                                            class="p-1.5 rounded text-slate-500 hover:bg-slate-200/70 hover:text-slate-800 transition"
                                            aria-label="Aksi">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/>
                                        </svg>
                                    </button>

                                    <div id="action-menu-{{ $c->id }}"
                                         class="action-dropdown hidden fixed w-36 rounded bg-white shadow-lg border border-slate-200 py-1 z-50 text-left">
                                        <a href="{{ route('customers.show', $c) }}"
                                           class="flex items-center gap-2 px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                            <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            <span>Detail</span>
                                        </a>
                                        @if(auth()->user()->isAdmin())
                                            <a href="{{ route('customers.edit', $c) }}"
                                               class="flex items-center gap-2 px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                                <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                                <span>Edit</span>
                                            </a>
                                            <form method="POST" action="{{ route('customers.destroy', $c) }}"
                                                  onsubmit="return confirm('Hapus pelanggan {{ addslashes($c->name) }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="w-full flex items-center gap-2 text-left px-3.5 py-2 text-xs font-medium text-rose-600 hover:bg-rose-50">
                                                    <svg class="w-3.5 h-3.5 text-rose-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                    <span>Delete</span>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada data pelanggan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Bottom Summary & Pagination -->
            <div class="pt-1">
                @if($customers->hasPages())
                    {{ $customers->links('partials.pagination') }}
                @else
                    <div class="text-sm text-slate-500 text-center sm:text-left">
                        Menampilkan <span class="font-semibold text-slate-700">{{ $customers->firstItem() ?? 0 }}</span>–<span class="font-semibold text-slate-700">{{ $customers->lastItem() ?? 0 }}</span>
                        dari <span class="font-semibold text-slate-700">{{ $customers->total() }}</span> data
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function toggleActionMenu(id, btn, event) {
        event.stopPropagation();
        const menu = document.getElementById(id);
        const isHidden = menu.classList.contains('hidden');

        document.querySelectorAll('.action-dropdown').forEach(el => el.classList.add('hidden'));

        if (isHidden) {
            menu.classList.remove('hidden');
            const rect = btn.getBoundingClientRect();
            const menuWidth = menu.offsetWidth || 144;
            const menuHeight = menu.offsetHeight || 110;

            let left = rect.right - menuWidth;
            if (left < 8) left = 8;

            let top = rect.bottom + 4;
            if (top + menuHeight > window.innerHeight - 8) {
                top = rect.top - menuHeight - 4;
            }

            menu.style.left = left + 'px';
            menu.style.top = top + 'px';
        }
    }

    document.addEventListener('click', function () {
        document.querySelectorAll('.action-dropdown').forEach(el => el.classList.add('hidden'));
    });

    window.addEventListener('scroll', function () {
        document.querySelectorAll('.action-dropdown').forEach(el => el.classList.add('hidden'));
    }, true);
</script>
@endpush
@endsection
