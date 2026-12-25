<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
@php
    $me = auth()->user();
    $menu = $me->isAdmin()
        ? [
            ['dashboard', 'Dashboard', 'dashboard'],
            ['transactions.index', 'Transaksi', 'transactions.*'],
            ['services.index', 'Layanan', 'services.*'],
            ['branches.index', 'Cabang', 'branches.*'],
            ['users.index', 'Pengguna', 'users.*'],
            ['reports.index', 'Laporan Pendapatan', 'reports.*'],
        ]
        : [
            ['dashboard', 'Dashboard', 'dashboard'],
            ['transactions.create', 'Input Transaksi', 'transactions.create'],
            ['transactions.index', 'Riwayat Transaksi', ['transactions.index', 'transactions.show']],
            ['services.index', 'Daftar Layanan', 'services.*'],
        ];
@endphp

<div class="min-h-screen lg:flex">
    <div id="overlay" class="fixed inset-0 z-30 hidden bg-black/40 lg:hidden"></div>

    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col border-r border-slate-200 bg-white transition-transform lg:static lg:translate-x-0">
        <div class="flex items-center gap-3 border-b border-slate-200 px-5 py-4">
            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-teal-500 text-lg font-bold text-white">u</div>
            <div>
                <p class="text-base font-bold leading-tight text-teal-700">uDerma</p>
                <p class="text-xs text-slate-500">Rekap Pendapatan</p>
            </div>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto p-3">
            @foreach ($menu as [$route, $label, $pattern])
                @php $active = request()->routeIs($pattern); @endphp
                <a href="{{ route($route) }}"
                   class="block rounded-lg px-3 py-2 text-sm font-medium {{ $active ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-100' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <div class="border-t border-slate-200 p-4">
            <p class="truncate text-sm font-semibold">{{ $me->name }}</p>
            <p class="text-xs text-slate-500">{{ $me->role_label }}@if ($me->branch) · {{ $me->branch->name }}@endif</p>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button class="btn btn-secondary btn-sm w-full">Keluar</button>
            </form>
        </div>
    </aside>

    <div class="min-w-0 flex-1">
        <header class="sticky top-0 z-20 flex items-center gap-3 border-b border-slate-200 bg-white px-4 py-3 lg:hidden">
            <button id="menu-btn" type="button" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm">☰ Menu</button>
            <span class="font-semibold text-teal-700">uDerma</span>
        </header>

        <main class="mx-auto max-w-6xl p-4 sm:p-6 lg:p-8">
            <div class="mb-6 flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-bold">@yield('heading', 'Dashboard')</h1>
                    @hasSection('subheading')
                        <p class="mt-1 text-sm text-slate-500">@yield('subheading')</p>
                    @endif
                </div>
                <div class="flex gap-2">@yield('actions')</div>
            </div>

            @if (session('success'))
                <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
