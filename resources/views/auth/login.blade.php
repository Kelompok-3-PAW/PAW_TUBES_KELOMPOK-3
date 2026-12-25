<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-gradient-to-br from-teal-50 to-cyan-100 p-4 antialiased">
<div class="w-full max-w-md">
    <div class="mb-6 text-center">
        <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-teal-500 text-2xl font-bold text-white">u</div>
        <h1 class="text-2xl font-bold text-teal-800">Klinik Kecantikan uDerma</h1>
        <p class="text-sm text-slate-600">Sistem Rekap Laporan Pendapatan</p>
    </div>

    <div class="card p-6">
        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="label">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="input">
                @error('email')<p class="input-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password" class="label">Kata sandi</label>
                <input id="password" name="password" type="password" required class="input">
                @error('password')<p class="input-error">{{ $message }}</p>@enderror
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300"> Ingat saya
            </label>
            <button class="btn btn-primary w-full">Masuk</button>
        </form>
    </div>

    @if (app()->environment('local'))
        <div class="mt-4 rounded-lg border border-teal-200 bg-white/70 p-4 text-xs text-slate-600">
            <p class="mb-1 font-semibold text-teal-800">Akun demo (kata sandi: <code>password</code>)</p>
            <p>Admin pusat: <code>admin@uderma.test</code></p>
            <p>Staf Bintaro: <code>staf.bintaro@uderma.test</code></p>
            <p>Staf Cinangka: <code>staf.cinangka@uderma.test</code></p>
            <p>Staf Pancoran: <code>staf.pancoran@uderma.test</code></p>
        </div>
    @endif
</div>
</body>
</html>
