@extends('layouts.app')

@section('title', $transaction->invoice_number)
@section('heading', 'Detail Transaksi')
@section('subheading', $transaction->invoice_number)
@section('actions')
    <a href="{{ route('transactions.index') }}" class="btn btn-secondary">← Kembali</a>
@endsection

@section('content')
@php $user = auth()->user(); @endphp
<div class="grid gap-6 lg:grid-cols-3">
    <div class="card overflow-hidden lg:col-span-2">
        <div class="border-b border-slate-200 px-5 py-4"><h2 class="font-semibold">Rincian layanan</h2></div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50"><tr><th class="th">Layanan</th><th class="th text-right">Harga</th><th class="th text-right">Jumlah</th><th class="th text-right">Subtotal</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($transaction->details as $d)
                        <tr>
                            <td class="td font-medium">{{ $d->service->name }}</td>
                            <td class="td text-right">@rupiah($d->price)</td>
                            <td class="td text-right">{{ $d->quantity }}</td>
                            <td class="td text-right font-semibold">@rupiah($d->subtotal)</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-slate-50">
                    <tr><td colspan="3" class="td text-right font-semibold">Total</td><td class="td text-right text-lg font-bold text-teal-700">@rupiah($transaction->total)</td></tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="space-y-4">
        <div class="card space-y-3 p-5 text-sm">
            <div class="flex justify-between"><span class="text-slate-500">Status</span><span class="badge {{ $transaction->status_badge }}">{{ $transaction->status_label }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Pelanggan</span><span class="font-medium">{{ $transaction->customer_name }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Tanggal</span><span>{{ $transaction->transaction_date->translatedFormat('d M Y H:i') }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Cabang</span><span>{{ $transaction->branch->name }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Metode bayar</span><span>{{ $transaction->payment_method }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Dicatat oleh</span><span>{{ $transaction->user->name }}</span></div>
            @if ($transaction->notes)<div><span class="text-slate-500">Catatan:</span> {{ $transaction->notes }}</div>@endif
        </div>

        @php
            $canPay = $transaction->status === 'pending';
            $canCancel = $transaction->status !== 'batal' && ($user->isAdmin() || $transaction->status === 'pending');
        @endphp
        @if ($canPay || $canCancel)
            <div class="card space-y-2 p-5">
                <h3 class="text-sm font-semibold">Ubah status</h3>
                @if ($canPay)
                    <form method="POST" action="{{ route('transactions.status', $transaction) }}" data-confirm-modal="Transaksi ini akan dicatat sebagai pendapatan." data-title="Tandai lunas?" data-button="Tandai lunas" data-color="primary">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="lunas">
                        <button class="btn btn-primary w-full">Tandai Lunas</button>
                    </form>
                @endif
                @if ($canCancel)
                    <form method="POST" action="{{ route('transactions.status', $transaction) }}" data-confirm-modal="Tindakan ini tidak dapat diurungkan." data-title="Batalkan transaksi?" data-button="Batalkan transaksi" data-color="danger">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="batal">
                        <button class="btn btn-danger w-full">Batalkan Transaksi</button>
                    </form>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
