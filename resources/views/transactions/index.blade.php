@extends('layouts.app')

@section('title', 'Transaksi')
@section('heading', auth()->user()->isAdmin() ? 'Semua Transaksi' : 'Riwayat Transaksi Cabang')
@section('actions')
    @if (auth()->user()->isStaff())
        <a href="{{ route('transactions.create') }}" class="btn btn-primary">+ Input Transaksi</a>
    @endif
@endsection

@section('content')
<form method="GET" class="card mb-4 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-4">
    <div class="lg:col-span-2">
        <label class="label" for="search">Cari</label>
        <input id="search" name="search" value="{{ request('search') }}" placeholder="Nama pelanggan / nomor invoice" class="input">
    </div>
    <div>
        <label class="label" for="from">Dari tanggal</label>
        <input id="from" name="from" type="date" value="{{ request('from') }}" class="input">
    </div>
    <div>
        <label class="label" for="to">Sampai tanggal</label>
        <input id="to" name="to" type="date" value="{{ request('to') }}" class="input">
    </div>
    @if (auth()->user()->isAdmin())
        <div>
            <label class="label" for="branch_id">Cabang</label>
            <select id="branch_id" name="branch_id" class="input">
                <option value="">Semua cabang</option>
                @foreach ($branches as $b)
                    <option value="{{ $b->id }}" @selected(request('branch_id') == $b->id)>{{ $b->name }}</option>
                @endforeach
            </select>
        </div>
    @endif
    <div>
        <label class="label" for="service_id">Layanan</label>
        <select id="service_id" name="service_id" class="input">
            <option value="">Semua layanan</option>
            @foreach ($services as $s)
                <option value="{{ $s->id }}" @selected(request('service_id') == $s->id)>{{ $s->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="label" for="status">Status</label>
        <select id="status" name="status" class="input">
            <option value="">Semua status</option>
            @foreach (\App\Models\Transaction::STATUSES as $key => $label)
                <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="label" for="payment_method">Metode bayar</label>
        <select id="payment_method" name="payment_method" class="input">
            <option value="">Semua metode</option>
            @foreach (\App\Models\Transaction::PAYMENT_METHODS as $m)
                <option value="{{ $m }}" @selected(request('payment_method') === $m)>{{ $m }}</option>
            @endforeach
        </select>
    </div>
    <div class="flex items-end gap-2">
        <button class="btn btn-primary">Terapkan</button>
        <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Reset</a>
    </div>
</form>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="th">@include('partials.sort-link', ['col' => 'invoice_number', 'label' => 'Invoice', 'defaultDir' => 'desc'])</th>
                    <th class="th">@include('partials.sort-link', ['col' => 'transaction_date', 'label' => 'Tanggal', 'defaultDir' => 'desc'])</th>
                    <th class="th">@include('partials.sort-link', ['col' => 'customer_name', 'label' => 'Pelanggan', 'defaultDir' => 'desc'])</th>
                    @if (auth()->user()->isAdmin())<th class="th">Cabang</th>@endif
                    <th class="th">Metode</th>
                    <th class="th">Status</th>
                    <th class="th text-right">@include('partials.sort-link', ['col' => 'total', 'label' => 'Total', 'defaultDir' => 'desc'])</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($transactions as $t)
                    <tr>
                        <td class="td"><a class="font-medium text-teal-700 hover:underline" href="{{ route('transactions.show', $t) }}">{{ $t->invoice_number }}</a></td>
                        <td class="td whitespace-nowrap">{{ $t->transaction_date->translatedFormat('d M Y H:i') }}</td>
                        <td class="td">{{ $t->customer_name }}</td>
                        @if (auth()->user()->isAdmin())<td class="td">{{ $t->branch->name }}</td>@endif
                        <td class="td">{{ $t->payment_method }}</td>
                        <td class="td"><span class="badge {{ $t->status_badge }}">{{ $t->status_label }}</span></td>
                        <td class="td text-right font-semibold">@rupiah($t->total)</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="td text-center text-slate-500">Tidak ada transaksi ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($transactions->hasPages())<div class="border-t border-slate-200 p-4">{{ $transactions->links() }}</div>@endif
</div>
@endsection
