@extends('layouts.app')

@section('title', 'Laporan Pendapatan')
@section('heading', 'Laporan Pendapatan')
@section('subheading', 'Pendapatan dihitung dari transaksi berstatus Lunas')
@section('actions')
    <a href="{{ route('reports.csv', request()->query()) }}" class="btn btn-secondary">⬇ Export CSV</a>
    <a href="{{ route('reports.print', request()->query()) }}" target="_blank" class="btn btn-primary">🖨 Cetak / PDF</a>
@endsection

@section('content')
<form method="GET" class="card mb-4 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-5">
    <div>
        <label class="label" for="period">Jenis laporan</label>
        <select id="period" name="period" class="input">
            <option value="harian" @selected($period === 'harian')>Harian</option>
            <option value="bulanan" @selected($period === 'bulanan')>Bulanan</option>
        </select>
    </div>
    <div>
        <label class="label" for="branch_id">Cabang</label>
        <select id="branch_id" name="branch_id" class="input">
            <option value="">Semua cabang</option>
            @foreach ($branches as $b)
                <option value="{{ $b->id }}" @selected($branchId == $b->id)>{{ $b->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="label" for="from">Dari tanggal</label>
        <input id="from" name="from" type="date" value="{{ $from->toDateString() }}" class="input">
    </div>
    <div>
        <label class="label" for="to">Sampai tanggal</label>
        <input id="to" name="to" type="date" value="{{ $to->toDateString() }}" class="input">
    </div>
    <div class="flex items-end"><button class="btn btn-primary w-full">Tampilkan</button></div>
    @if ($errors->any())
        <div class="sm:col-span-2 lg:col-span-5">
            @foreach ($errors->all() as $e)<p class="input-error">{{ $e }}</p>@endforeach
        </div>
    @endif
</form>

<div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
    <div class="card p-4"><p class="text-xs font-medium uppercase text-slate-500">Total pendapatan</p><p class="mt-1 text-xl font-bold text-teal-700">@rupiah($totalRevenue)</p></div>
    <div class="card p-4"><p class="text-xs font-medium uppercase text-slate-500">Jumlah transaksi</p><p class="mt-1 text-xl font-bold">{{ $totalCount }}</p></div>
    <div class="card p-4"><p class="text-xs font-medium uppercase text-slate-500">Rata-rata / transaksi</p><p class="mt-1 text-xl font-bold">@rupiah($average)</p></div>
</div>

<div class="card mt-6 overflow-hidden">
    <div class="border-b border-slate-200 px-5 py-4">
        <h2 class="font-semibold">Rekap {{ $period }} — {{ $branchName }}</h2>
        <p class="text-xs text-slate-500">{{ $from->translatedFormat('d F Y') }} s.d. {{ $to->translatedFormat('d F Y') }}</p>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50"><tr><th class="th">Periode</th><th class="th text-right">Transaksi</th><th class="th w-1/3">Grafik</th><th class="th text-right">Pendapatan</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($rows as $r)
                    <tr>
                        <td class="td font-medium">{{ $r['label'] }}</td>
                        <td class="td text-right">{{ $r['count'] }}</td>
                        <td class="td"><div class="h-3 rounded bg-slate-100"><div class="h-3 rounded bg-teal-500" style="width: {{ round($r['total'] / $maxRow * 100) }}%"></div></div></td>
                        <td class="td text-right font-semibold">@rupiah($r['total'])</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="td text-center text-slate-500">Tidak ada data pada periode ini.</td></tr>
                @endforelse
            </tbody>
            @if ($rows->isNotEmpty())
                <tfoot class="bg-slate-50"><tr><td class="td font-semibold">Total</td><td class="td text-right font-semibold">{{ $totalCount }}</td><td></td><td class="td text-right font-bold text-teal-700">@rupiah($totalRevenue)</td></tr></tfoot>
            @endif
        </table>
    </div>
</div>

<div class="card mt-6 overflow-hidden">
    <div class="border-b border-slate-200 px-5 py-4"><h2 class="font-semibold">Rekap per cabang</h2></div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50"><tr><th class="th">Cabang</th><th class="th text-right">Transaksi</th><th class="th text-right">Pendapatan</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($perBranch as $b)
                    <tr><td class="td font-medium">{{ $b['name'] }}</td><td class="td text-right">{{ $b['count'] }}</td><td class="td text-right font-semibold">@rupiah($b['total'])</td></tr>
                @empty
                    <tr><td colspan="3" class="td text-center text-slate-500">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
