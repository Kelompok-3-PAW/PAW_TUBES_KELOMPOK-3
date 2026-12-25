<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Akses ditolak</title>
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-50 p-4">
<div class="card max-w-md p-8 text-center">
    <p class="text-5xl font-bold text-rose-500">403</p>
    <h1 class="mt-2 text-xl font-bold">Akses ditolak</h1>
    <p class="mt-2 text-sm text-slate-600">{{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses ke halaman ini.' }}</p>
    <a href="{{ url('/') }}" class="btn btn-primary mt-6">Kembali ke Dashboard</a>
</div>
</body>
</html>
