@extends('layouts.app')

@section('title', 'Detail Pelanggan — PT Gopala Kana Rasa')

@section('content')
<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2.5">
            <h1 class="text-xl sm:text-2xl font-bold text-slate-800">{{ $customer->name }}</h1>
            @if($customer->segment)
                <span class="px-2.5 py-0.5 rounded text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">{{ $customer->segment }}</span>
            @endif
        </div>
        <div class="flex flex-wrap gap-2">
            @if(auth()->user()->isAdmin())
                <a href="{{ route('customers.edit', $customer) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded bg-emerald-800 hover:bg-emerald-900 text-white text-sm font-semibold shadow-sm transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    <span>Edit Pelanggan</span>
                </a>
            @endif
            <a href="{{ route('customers.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold shadow-sm transition shrink-0">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    <!-- CRM IDIC Value Summary -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-md border border-slate-200 shadow-sm p-4">
            <div class="text-xs font-medium text-slate-500">Total Order (Frekuensi)</div>
            <div class="text-2xl font-bold text-slate-800 tabular-nums mt-1">{{ $customer->orders->count() }} Order</div>
        </div>
        <div class="bg-white rounded-md border border-slate-200 shadow-sm p-4">
            <div class="text-xs font-medium text-slate-500">Total Nilai Tagihan</div>
            <div class="text-2xl font-bold text-emerald-800 tabular-nums mt-1">{{ \App\Services\CrmService::formatRupiah($totalInvoiced) }}</div>
        </div>
        <div class="bg-white rounded-md border border-slate-200 shadow-sm p-4">
            <div class="text-xs font-medium text-slate-500">Total Pembayaran Diterima</div>
            <div class="text-2xl font-bold text-sky-700 tabular-nums mt-1">{{ \App\Services\CrmService::formatRupiah($totalPaid) }}</div>
        </div>
    </div>

    <!-- Identify, Differentiate & Customize -->
    <div class="bg-white rounded-md border border-slate-200 shadow-sm p-4 sm:p-6">
        <h2 class="font-bold text-slate-800 text-sm pb-3 mb-4 border-b border-slate-100">Profil Pelanggan (Identify, Differentiate &amp; Customize)</h2>
        <div class="space-y-4 text-sm">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Pelanggan</label>
                    <input type="text" value="{{ $customer->name }}" disabled class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 text-slate-600 cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Perusahaan / Brand</label>
                    <input type="text" value="{{ $customer->company_brand ?? '-' }}" disabled class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 text-slate-600 cursor-not-allowed">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor WhatsApp</label>
                    <input type="text" value="{{ $customer->whatsapp_number }}" disabled class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 text-slate-600 cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                    <input type="text" value="{{ $customer->email ?? '-' }}" disabled class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 text-slate-600 cursor-not-allowed">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Segmen Pelanggan (Differentiate)</label>
                    <input type="text" value="{{ $customer->segment ?? '-' }}" disabled class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 text-slate-600 cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Preferensi &amp; Kebutuhan Khusus (Customize)</label>
                    <input type="text" value="{{ $customer->preferences ?? '-' }}" disabled class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 text-slate-600 cursor-not-allowed">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat</label>
                    <textarea rows="2" disabled class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 text-slate-600 cursor-not-allowed">{{ $customer->address ?? '-' }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Pelanggan</label>
                    <textarea rows="2" disabled class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2 text-slate-600 cursor-not-allowed">{{ $customer->notes ?? '-' }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <!-- Interact: Log Interaksi & Keluhan -->
        <div class="lg:col-span-2 bg-white rounded-md border border-slate-200 shadow-sm p-4 sm:p-6 space-y-4">
            <h2 class="font-bold text-slate-800 text-sm pb-2 border-b border-slate-100">Riwayat Interaksi &amp; Keluhan Pelanggan (Interact)</h2>

            @if(auth()->user()->isAdmin())
                <form method="POST" action="{{ route('customers.interactions.store', $customer) }}" class="bg-slate-50 rounded border border-slate-200 p-3.5 space-y-3 text-xs">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Jenis Interaksi *</label>
                            <select name="interaction_type" required class="w-full rounded border border-slate-300 bg-white px-2.5 py-1.5">
                                <option value="follow_up">Follow Up</option>
                                <option value="complaint">Keluhan Pelanggan</option>
                                <option value="consultation">Konsultasi</option>
                                <option value="note">Catatan Umum</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Kanal *</label>
                            <select name="channel" required class="w-full rounded border border-slate-300 bg-white px-2.5 py-1.5">
                                <option value="whatsapp">WhatsApp</option>
                                <option value="phone">Telepon</option>
                                <option value="email">Email</option>
                                <option value="meeting">Meeting</option>
                                <option value="other">Lainnya</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Terkait Order (Opsional)</label>
                            <select name="order_id" class="w-full rounded border border-slate-300 bg-white px-2.5 py-1.5">
                                <option value="">-- Umum / Tanpa Order --</option>
                                @foreach($customer->orders as $ord)
                                    <option value="{{ $ord->id }}">{{ $ord->order_number }} — {{ $ord->title }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Ringkasan Interaksi / Keluhan *</label>
                        <textarea name="summary" rows="2" required placeholder="Tuliskan hasil follow-up, feedback, atau detail keluhan pelanggan..."
                                  class="w-full rounded border border-slate-300 bg-white px-3 py-2"></textarea>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded bg-emerald-800 hover:bg-emerald-900 text-white font-semibold transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Catat Interaksi</span>
                        </button>
                    </div>
                </form>
            @endif

            <div class="divide-y divide-slate-100 text-xs">
                @forelse($customer->crmInteractions as $ci)
                    <div class="py-3 flex flex-col sm:flex-row sm:items-start justify-between gap-2">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="px-2 py-0.5 rounded font-semibold {{ $ci->interaction_type === 'complaint' ? 'bg-rose-50 text-rose-700 border border-rose-200' : ($ci->interaction_type === 'follow_up' ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-slate-100 text-slate-700 border border-slate-200') }}">
                                    {{ match($ci->interaction_type) { 'follow_up' => 'Follow Up', 'complaint' => 'Keluhan', 'consultation' => 'Konsultasi', default => 'Catatan' } }}
                                </span>
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 uppercase">{{ $ci->channel }}</span>
                                @if($ci->order)
                                    <a href="{{ route('orders.show', $ci->order) }}" class="font-semibold text-emerald-700 hover:underline">{{ $ci->order->order_number }}</a>
                                @endif
                                <span class="text-slate-400">• {{ $ci->created_at?->format('d M Y H:i') }} oleh {{ $ci->createdBy?->full_name }}</span>
                            </div>
                            <p class="text-slate-700">{{ $ci->summary }}</p>
                        </div>

                        @if($ci->interaction_type === 'complaint')
                            <div class="shrink-0">
                                @if(auth()->user()->isAdmin())
                                    <form method="POST" action="{{ route('crm-interactions.update-status', $ci) }}" class="flex items-center gap-1.5">
                                        @csrf
                                        @method('PATCH')
                                        <select name="complaint_status" onchange="this.form.submit()"
                                                class="rounded border border-slate-300 bg-white px-2 py-1 text-[11px] font-semibold {{ $ci->complaint_status === 'resolved' ? 'text-emerald-700' : ($ci->complaint_status === 'in_progress' ? 'text-amber-700' : 'text-rose-700') }}">
                                            <option value="open" {{ $ci->complaint_status === 'open' ? 'selected' : '' }}>Open</option>
                                            <option value="in_progress" {{ $ci->complaint_status === 'in_progress' ? 'selected' : '' }}>Diproses</option>
                                            <option value="resolved" {{ $ci->complaint_status === 'resolved' ? 'selected' : '' }}>Selesai</option>
                                        </select>
                                    </form>
                                @else
                                    <span class="px-2 py-0.5 rounded font-semibold {{ $ci->complaint_status === 'resolved' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-800' }}">
                                        {{ ucfirst(str_replace('_', ' ', $ci->complaint_status ?? 'open')) }}
                                    </span>
                                @endif
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="py-4 text-center text-slate-500">Belum ada catatan interaksi CRM.</p>
                @endforelse
            </div>
        </div>

        <!-- Order History -->
        <div class="bg-white rounded-md border border-slate-200 shadow-sm p-4 sm:p-5 space-y-3">
            <h2 class="font-bold text-slate-800 text-sm pb-2 border-b border-slate-100">Riwayat Order ({{ $customer->orders->count() }})</h2>
            <div class="divide-y divide-slate-100 text-xs">
                @forelse($customer->orders as $ord)
                    <div class="py-2.5 flex items-start justify-between gap-2">
                        <div>
                            <a href="{{ route('orders.show', $ord) }}" class="font-bold text-emerald-800 hover:underline tabular-nums">{{ $ord->order_number }}</a>
                            <div class="font-medium text-slate-800">{{ $ord->title }}</div>
                            <div class="text-slate-400">{{ $ord->order_date?->format('d M Y') }} • {{ $ord->category?->name }}</div>
                        </div>
                        <span class="px-2 py-0.5 rounded text-[11px] font-semibold shrink-0 {{ $ord->overall_status === 'selesai' ? 'bg-emerald-50 text-emerald-700' : ($ord->overall_status === 'dibatalkan' ? 'bg-rose-50 text-rose-700' : 'bg-sky-50 text-sky-700') }}">
                            {{ $ord->overallStatusLabel() }}
                        </span>
                    </div>
                @empty
                    <p class="py-4 text-center text-slate-500">Belum ada order.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
