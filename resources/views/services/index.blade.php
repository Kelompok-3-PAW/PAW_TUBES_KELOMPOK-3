@extends('layouts.app')

@section('title', 'Layanan')
@section('heading', auth()->user()->isAdmin() ? 'Data Layanan' : 'Daftar Layanan & Harga')
@section('actions')
    @if (auth()->user()->isAdmin())
        <a href="{{ route('services.create') }}" class="btn btn-primary">+ Tambah Layanan</a>
    @endif
@endsection

@section('content')
<form method="GET" class="card mb-4 flex flex-wrap items-end gap-3 p-4">
    <div class="min-w-48 flex-1">
        <label class="label" for="search">Cari</label>
        <input id="search" name="search" value="{{ request('search') }}" placeholder="Nama / deskripsi layanan" class="input">
    </div>
    @if (auth()->user()->isAdmin())
        <div>
            <label class="label" for="status">Status</label>
            <select id="status" name="status" class="input">
                <option value="">Semua</option>
                <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
            </select>
        </div>
    @endif
    <button class="btn btn-primary">Terapkan</button>
    <a href="{{ route('services.index') }}" class="btn btn-secondary">Reset</a>
</form>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="th">@include('partials.sort-link', ['col' => 'name', 'label' => 'Layanan'])</th>
                    <th class="th">Deskripsi</th>
                    <th class="th text-right">@include('partials.sort-link', ['col' => 'price', 'label' => 'Harga'])</th>
                    @if (auth()->user()->isAdmin())<th class="th">Status</th><th class="th text-right">Aksi</th>@endif
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($services as $s)
                    <tr>
                        <td class="td font-medium">{{ $s->name }}</td>
                        <td class="td text-slate-500">{{ $s->description ?? '-' }}</td>
                        <td class="td text-right font-semibold">@rupiah($s->price)</td>
                        @if (auth()->user()->isAdmin())
                            <td class="td"><span class="badge {{ $s->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">{{ $s->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td class="td">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('services.edit', $s) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                    <form method="POST" action="{{ route('services.destroy', $s) }}" data-confirm-modal="{{ $s->name }} akan hilang dari daftar layanan. Riwayat transaksi tetap tersimpan." data-title="Hapus layanan?" data-button="Hapus" data-color="danger">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="5" class="td text-center text-slate-500">Tidak ada layanan ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($services->hasPages())<div class="border-t border-slate-200 p-4">{{ $services->links() }}</div>@endif
</div>
@endsection