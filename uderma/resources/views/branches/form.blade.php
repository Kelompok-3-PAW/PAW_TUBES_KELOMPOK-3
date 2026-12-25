@extends('layouts.app')

@php $editing = $branch->exists; @endphp
@section('title', $editing ? 'Ubah Cabang' : 'Tambah Cabang')
@section('heading', $editing ? 'Ubah Cabang' : 'Tambah Cabang')

@section('content')
<form method="POST" action="{{ $editing ? route('branches.update', $branch) : route('branches.store') }}" class="card max-w-2xl space-y-4 p-6">
    @csrf
    @if ($editing) @method('PUT') @endif

    <div>
        <label class="label" for="name">Nama cabang</label>
        <input id="name" name="name" value="{{ old('name', $branch->name) }}" class="input" required>
        @error('name')<p class="input-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="label" for="address">Alamat</label>
        <textarea id="address" name="address" rows="3" class="input" required>{{ old('address', $branch->address) }}</textarea>
        @error('address')<p class="input-error">{{ $message }}</p>@enderror
    </div>

    <div class="flex gap-2 pt-2">
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('branches.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
