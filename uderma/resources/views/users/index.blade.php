@extends('layouts.app')

@section('title', 'Pengguna')
@section('heading', 'Akun Pengguna')
@section('actions')
    <a href="{{ route('users.create') }}" class="btn btn-primary">+ Tambah Akun</a>
@endsection

@section('content')
<form method="GET" class="card mb-4 flex flex-wrap items-end gap-3 p-4">
    <div class="min-w-48 flex-1">
        <label class="label" for="search">Cari</label>
        <input id="search" name="search" value="{{ request('search') }}" placeholder="Nama / email" class="input">
    </div>
    <div>
        <label class="label" for="role">Peran</label>
        <select id="role" name="role" class="input">
            <option value="">Semua</option>
            <option value="admin" @selected(request('role') === 'admin')>Admin Pusat</option>
            <option value="staff" @selected(request('role') === 'staff')>Staf Cabang</option>
        </select>
    </div>
    <div>
        <label class="label" for="branch_id">Cabang</label>
        <select id="branch_id" name="branch_id" class="input">
            <option value="">Semua</option>
            @foreach ($branches as $b)
                <option value="{{ $b->id }}" @selected(request('branch_id') == $b->id)>{{ $b->name }}</option>
            @endforeach
        </select>
    </div>
    <button class="btn btn-primary">Terapkan</button>
    <a href="{{ route('users.index') }}" class="btn btn-secondary">Reset</a>
</form>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="th">@include('partials.sort-link', ['col' => 'name', 'label' => 'Nama'])</th>
                    <th class="th">@include('partials.sort-link', ['col' => 'email', 'label' => 'Email'])</th>
                    <th class="th">@include('partials.sort-link', ['col' => 'role', 'label' => 'Peran'])</th>
                    <th class="th">Cabang</th>
                    <th class="th text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($users as $u)
                    <tr>
                        <td class="td font-medium">{{ $u->name }}</td>
                        <td class="td text-slate-500">{{ $u->email }}</td>
                        <td class="td"><span class="badge {{ $u->isAdmin() ? 'bg-violet-100 text-violet-700' : 'bg-sky-100 text-sky-700' }}">{{ $u->role_label }}</span></td>
                        <td class="td">{{ $u->branch->name ?? '—' }}</td>
                        <td class="td">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('users.edit', $u) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                @if ($u->id !== auth()->id())
                                    <form method="POST" action="{{ route('users.destroy', $u) }}" data-confirm-modal="Akun {{ $u->name }} tidak bisa login lagi. Riwayat transaksinya tetap tersimpan." data-title="Hapus akun?" data-button="Hapus" data-color="danger">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="td text-center text-slate-500">Tidak ada pengguna ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($users->hasPages())<div class="border-t border-slate-200 p-4">{{ $users->links() }}</div>@endif
</div>
@endsection