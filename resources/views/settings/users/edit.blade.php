@extends('layouts.app')

@section('title', 'Edit Pengguna — PT Gopala Kana Rasa')

@section('content')
<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Edit Pengguna: {{ $user->full_name }}</h1>
        <a href="{{ route('settings.index', ['tab' => 'users']) }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold shadow-sm transition shrink-0">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali</span>
        </a>
    </div>

    <div class="bg-white rounded-md border border-slate-200 shadow-sm p-4 sm:p-6">
        <form method="POST" action="{{ route('settings.users.update', $user) }}" class="space-y-4 text-sm">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="full_name" class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap *</label>
                    <input id="full_name" type="text" name="full_name" value="{{ old('full_name', $user->full_name) }}" required placeholder="Masukkan nama lengkap pengguna"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Email *</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required placeholder="nama@gkr.co.id"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi Baru (Opsional)</label>
                    <input id="password" type="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah sandi"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
                <div>
                    <label for="phone" class="block text-xs font-semibold text-slate-700 mb-1">Nomor Telepon / WhatsApp</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="081234567890 (opsional)"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 focus:border-emerald-700 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="role_id" class="block text-xs font-semibold text-slate-700 mb-1">Peran (Role) *</label>
                    <select id="role_id" name="role_id" required
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 bg-white focus:border-emerald-700 focus:outline-none">
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ (string) old('role_id', $user->role_id) === (string) $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="division_id" class="block text-xs font-semibold text-slate-700 mb-1">Divisi (Untuk Role Divisi)</label>
                    <select id="division_id" name="division_id"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 bg-white focus:border-emerald-700 focus:outline-none">
                        <option value="">-- Tidak Terikat Divisi --</option>
                        @foreach($divisions as $div)
                            <option value="{{ $div->id }}" {{ (string) old('division_id', $user->division_id) === (string) $div->id ? 'selected' : '' }}>{{ $div->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="pt-1">
                <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                           class="rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                    <span>Akun Aktif</span>
                </label>
            </div>

            <div class="flex justify-end pt-3 border-t border-slate-100">
                <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-emerald-800 hover:bg-emerald-900 text-white font-semibold shadow-sm transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
