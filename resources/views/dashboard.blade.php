@extends('layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('subheading')
    {{ auth()->user()->isAdmin() ? 'Ringkasan seluruh cabang' : 'Ringkasan ' . (auth()->user()->branch->name ?? 'cabang Anda') }} · {{ now()->translatedFormat('l, d F Y') }}
@endsection

@section('content')
<div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
    <div class="card p-4">
        <p class="text-xs font-medium uppercase text-slate-500">Pendapatan hari ini</p>
        <p class="mt-1 text-xl font-bold text-teal-700">@rupiah($todayRevenue)</p>
        <p class="text-xs text-slate-500">{{ $todayCount }} transaksi lunas</p>
    </div>
    <div class="card p-4">
        <p class="text-xs font-medium uppercase text-slate-500">Pendapatan bulan ini</p>
        <p class="mt-1 text-xl font-bold text-teal-700">@rupiah($monthRevenue)</p>
        <p class="text-xs text-slate-500">{{ $monthCount }} transaksi lunas</p>
    </div>
    <div class="card p-4">
        <p class="text-xs font-medium uppercase text-slate-500">Rata-rata / transaksi</p>
        <p class="mt-1 text-xl font-bold">@rupiah($monthCount > 0 ? $monthRevenue / $monthCount : 0)</p>
        <p class="text-xs text-slate-500">bulan ini</p>
    </div>
    <div class="card p-4">
        <p class="text-xs font-medium uppercase text-slate-500">Menunggu pembayaran</p>
        <p class="mt-1 text-xl font-bold text-amber-600">{{ $pendingCount }}</p>
        <p class="text-xs text-slate-500">transaksi</p>
    </div>
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-2">
    <div class="card p-5">
        <h2 class="mb-4 font-semibold">Pendapatan 7 hari terakhir</h2>
        <div class="space-y-2">
            @foreach ($chart as $bar)
                <div class="flex items-center gap-3 text-xs">
                    <span class="w-20 shrink-0 text-slate-500">{{ $bar['label'] }}</span>
                    <div class="h-5 flex-1 rounded bg-slate-100">
                        <div class="h-5 rounded bg-teal-500" style="width: {{ round($bar['value'] / $chartMax * 100) }}%"></div>
                    </div>
                    <span class="w-24 shrink-0 text-right font-medium">@rupiah($bar['value'])</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card p-5">
        <h2 class="mb-4 font-semibold">Layanan terlaris bulan ini</h2>
        @forelse ($topServices as $row)
            <div class="flex items-center justify-between border-b border-slate-100 py-2 text-sm last:border-0">
                <div>
                    <p class="font-medium">{{ $row->service->name ?? '-' }}</p>
                    <p class="text-xs text-slate-500">{{ $row->qty }}× terjual</p>
                </div>
                <span class="font-semibold text-teal-700">@rupiah($row->revenue)</span>
            </div>
        @empty
            <p class="text-sm text-slate-500">Belum ada data bulan ini.</p>
        @endforelse
    </div>
</div>

@if (auth()->user()->isAdmin())
    <div class="card mt-6 overflow-hidden">
        <div class="border-b border-slate-200 px-5 py-4"><h2 class="font-semibold">Pendapatan per cabang (bulan ini)</h2></div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50"><tr><th class="th">Cabang</th><th class="th text-right">Transaksi</th><th class="th text-right">Pendapatan</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($branchRevenue as $b)
                        <tr><td class="td font-medium">{{ $b->name }}</td><td class="td text-right">{{ $b->count }}</td><td class="td text-right font-semibold">@rupiah($b->revenue)</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

<div class="card mt-6 overflow-hidden">
    <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
        <h2 class="font-semibold">Transaksi terbaru</h2>
        <a href="{{ route('transactions.index') }}" class="text-sm text-teal-700 hover:underline">Lihat semua</a>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50"><tr><th class="th">Invoice</th><th class="th">Pelanggan</th>@if(auth()->user()->isAdmin())<th class="th">Cabang</th>@endif<th class="th">Status</th><th class="th text-right">Total</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($recent as $t)
                    <tr>
                        <td class="td"><a class="font-medium text-teal-700 hover:underline" href="{{ route('transactions.show', $t) }}">{{ $t->invoice_number }}</a><div class="text-xs text-slate-400">{{ $t->transaction_date->translatedFormat('d M Y H:i') }}</div></td>
                        <td class="td">{{ $t->customer_name }}</td>
                        @if(auth()->user()->isAdmin())<td class="td">{{ $t->branch->name }}</td>@endif
                        <td class="td"><span class="badge {{ $t->status_badge }}">{{ $t->status_label }}</span></td>
                        <td class="td text-right font-semibold">@rupiah($t->total)</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="td text-center text-slate-500">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
