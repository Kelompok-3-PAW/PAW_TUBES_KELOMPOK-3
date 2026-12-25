@extends('layouts.app')

@section('title', 'Cabang')
@section('heading', 'Data Cabang')
@section('actions')
    <a href="{{ route('branches.create') }}" class="btn btn-primary">+ Tambah Cabang</a>
@endsection

@section('content')
<form method="GET" class="card mb-4 flex flex-wrap items-end gap-3 p-4">
    <div class="min-w-48 flex-1">
        <label class="label" for="search">Cari</label>
        <input id="search" name="search" value="{{ request('search') }}" placeholder="Nama / alamat cabang" class="input">
    </div>
    <button class="btn btn-primary">Terapkan</button>
    <a href="{{ route('branches.index') }}" class="btn btn-secondary">Reset</a>
</form>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="th">@include('partials.sort-link', ['col' => 'name', 'label' => 'Nama cabang'])</th>
                    <th class="th">Alamat</th>
                    <th class="th text-right">Pengguna</th>
                    <th class="th text-right">Transaksi</th>
                    <th class="th text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($branches as $b)
                    <tr>
                        <td class="td font-medium">{{ $b->name }}</td>
                        <td class="td text-slate-500">{{ $b->address }}</td>
                        <td class="td text-right">{{ $b->users_count }}</td>
                        <td class="td text-right">{{ $b->transactions_count }}</td>
                        <td class="td">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('branches.edit', $b) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                <form method="POST" action="{{ route('branches.destroy', $b) }}" data-confirm-modal="{{ $b->name }} dan akun staf di cabang ini akan dihapus. Riwayat transaksi tetap tersimpan." data-title="Hapus cabang?" data-button="Hapus" data-color="danger">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="td text-center text-slate-500">Tidak ada cabang ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($branches->hasPages())<div class="border-t border-slate-200 p-4">{{ $branches->links() }}</div>@endif
</div>
@endsection