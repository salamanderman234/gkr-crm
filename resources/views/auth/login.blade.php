<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk — PT Gopala Kana Rasa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #063729;
            background-image:
                radial-gradient(ellipse at top left, rgba(52, 211, 153, 0.14), transparent 55%),
                radial-gradient(ellipse at bottom right, rgba(251, 191, 36, 0.10), transparent 55%),
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120' viewBox='0 0 120 120'%3E%3Cg fill='none' stroke-linecap='round' stroke-linejoin='round'%3E%3C!-- Botanical leaf sprigs --%3E%3Cg stroke='%236ee7b7' stroke-opacity='0.18' stroke-width='1.3'%3E%3Cpath d='M18 102 C30 78, 48 64, 68 56'/%3E%3Cpath d='M32 84 C24 72, 28 58, 42 56 C44 68, 38 80, 32 84 Z' fill='%2310b981' fill-opacity='0.08'/%3E%3Cpath d='M48 70 C54 56, 68 50, 76 58 C68 68, 56 72, 48 70 Z' fill='%2310b981' fill-opacity='0.08'/%3E%3Cpath d='M38 78 C50 82, 58 92, 54 104 C42 100, 36 88, 38 78 Z' fill='%2310b981' fill-opacity='0.06'/%3E%3C/g%3E%3Cg stroke='%23fcd34d' stroke-opacity='0.15' stroke-width='1.2'%3E%3Cpath d='M78 42 C90 26, 102 16, 114 10'/%3E%3Cpath d='M86 32 C80 20, 86 10, 98 12 C98 22, 92 30, 86 32 Z' fill='%23fbbf24' fill-opacity='0.06'/%3E%3Cpath d='M94 24 C104 24, 112 32, 110 42 C100 40, 94 32, 94 24 Z' fill='%23fbbf24' fill-opacity='0.06'/%3E%3Ccircle cx='20' cy='24' r='2.5' fill='%23fcd34d' fill-opacity='0.18'/%3E%3Ccircle cx='28' cy='18' r='1.5' fill='%236ee7b7' fill-opacity='0.22'/%3E%3Ccircle cx='96' cy='92' r='2.5' fill='%236ee7b7' fill-opacity='0.20'/%3E%3Ccircle cx='104' cy='84' r='1.5' fill='%23fcd34d' fill-opacity='0.18'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white/95 backdrop-blur-md rounded-3xl shadow-2xl border border-white/30 p-8">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-slate-900">Login</h1>
        </div>

        @if($errors->any())
            <div class="mb-4 bg-rose-50 border-l-4 border-rose-600 border-y border-r border-rose-200 px-4 py-3 text-xs font-medium text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       placeholder="nama@gkr.co.id"
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-emerald-700 focus:outline-none">
            </div>
            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                <input id="password" type="password" name="password" required
                       placeholder="••••••••"
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-emerald-700 focus:outline-none">
            </div>
            <div class="flex items-center">
                <input id="remember" type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}
                       class="h-4 w-4 rounded border-slate-300 text-emerald-800 focus:ring-emerald-700 accent-emerald-800 cursor-pointer">
                <label for="remember" class="ml-2 text-xs font-medium text-slate-600 cursor-pointer select-none">
                    Ingat saya
                </label>
            </div>
            <button type="submit" class="w-full rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white font-semibold text-sm py-2.5 shadow-sm transition">
                Masuk
            </button>
        </form>
    </div>
</body>
</html>
