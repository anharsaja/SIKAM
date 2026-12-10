<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Register H') - SIKAM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/register-h.css') }}">
    @stack('head')
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
    <div class="flex min-h-screen">
        @include('layouts.sidebar')
        <div class="min-w-0 flex-1 overflow-x-hidden">
            <header class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-700 bg-slate-900 px-6 py-4 shadow-sm sm:px-8">
                <div>
                    <h1 class="text-2xl font-bold text-white">@yield('title', 'Register H')</h1>
                    <p class="mt-0.5 text-sm text-slate-400">Data pelanggaran dan hukuman tata tertib WBP</p>
                </div>
                <div class="hidden text-right sm:block">
                    <strong class="block text-sm text-white">{{ now()->translatedFormat('d F Y') }}</strong>
                    <span class="block text-[11px] text-slate-400">{{ now()->translatedFormat('l') }}</span>
                </div>
            </header>
            <main class="space-y-8 p-6 sm:p-8">
                @if (session('success'))
                    <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800" role="status">{{ session('success') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    <script src="{{ asset('js/register-h-actions.js') }}" defer></script>
</body>
</html>
