@extends('layouts.app')

@php $editing = $service->exists; @endphp
@section('title', $editing ? 'Ubah Layanan' : 'Tambah Layanan')
@section('heading', $editing ? 'Ubah Layanan' : 'Tambah Layanan')

@section('content')
<form method="POST" action="{{ $editing ? route('services.update', $service) : route('services.store') }}" class="card max-w-2xl space-y-4 p-6">
    @csrf
    @if ($editing) @method('PUT') @endif

    <div>
        <label class="label" for="name">Nama layanan</label>
        <input id="name" name="name" value="{{ old('name', $service->name) }}" class="input" required>
        @error('name')<p class="input-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="label" for="price">Harga (Rp)</label>
        <input id="price" name="price" type="number" min="0" step="1" value="{{ old('price', $editing ? (int) $service->price : '') }}" class="input" required>
        @error('price')<p class="input-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="label" for="description">Deskripsi</label>
        <textarea id="description" name="description" rows="3" class="input">{{ old('description', $service->description) }}</textarea>
        @error('description')<p class="input-error">{{ $message }}</p>@enderror
    </div>
    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300" @checked(old('is_active', $service->is_active))>
        Layanan aktif (dapat dipilih saat input transaksi)
    </label>

    <div class="flex gap-2 pt-2">
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('services.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
