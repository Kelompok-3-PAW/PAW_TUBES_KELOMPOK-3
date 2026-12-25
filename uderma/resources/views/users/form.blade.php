@extends('layouts.app')

@php $editing = $user->exists; @endphp
@section('title', $editing ? 'Ubah Akun' : 'Tambah Akun')
@section('heading', $editing ? 'Ubah Akun Pengguna' : 'Tambah Akun Pengguna')

@section('content')
<form method="POST" action="{{ $editing ? route('users.update', $user) : route('users.store') }}" class="card max-w-2xl space-y-4 p-6">
    @csrf
    @if ($editing) @method('PUT') @endif

    <div>
        <label class="label" for="name">Nama lengkap</label>
        <input id="name" name="name" value="{{ old('name', $user->name) }}" class="input" required>
        @error('name')<p class="input-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="label" for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" class="input" required>
        @error('email')<p class="input-error">{{ $message }}</p>@enderror
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="label" for="password">Kata sandi @if($editing)<span class="font-normal text-slate-400">(kosongkan jika tidak diubah)</span>@endif</label>
            <input id="password" name="password" type="password" class="input" @required(! $editing)>
            @error('password')<p class="input-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="label" for="password_confirmation">Ulangi kata sandi</label>
            <input id="password_confirmation" name="password_confirmation" type="password" class="input">
        </div>
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="label" for="role">Peran</label>
            <select id="role" name="role" class="input" @disabled($editing && $user->id === auth()->id())>
                <option value="staff" @selected(old('role', $user->role) === 'staff')>Staf Cabang</option>
                <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin Pusat</option>
            </select>
            @if ($editing && $user->id === auth()->id())<input type="hidden" name="role" value="admin"><p class="mt-1 text-xs text-slate-500">Peran akun Anda sendiri tidak dapat diubah.</p>@endif
            @error('role')<p class="input-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="label" for="branch_id">Cabang <span class="font-normal text-slate-400">(wajib untuk staf)</span></label>
            <select id="branch_id" name="branch_id" class="input">
                <option value="">— Pilih cabang —</option>
                @foreach ($branches as $b)
                    <option value="{{ $b->id }}" @selected(old('branch_id', $user->branch_id) == $b->id)>{{ $b->name }}</option>
                @endforeach
            </select>
            @error('branch_id')<p class="input-error">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="flex gap-2 pt-2">
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
