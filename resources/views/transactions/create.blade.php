@extends('layouts.app')

@section('title', 'Input Transaksi')
@section('heading', 'Input Transaksi')
@section('subheading', 'Cabang: ' . auth()->user()->branch->name)

@section('content')
<form method="POST" action="{{ route('transactions.store') }}" class="grid gap-6 lg:grid-cols-3">
    @csrf

    <div class="card space-y-4 p-6 lg:col-span-2">
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label" for="customer_name">Nama pelanggan</label>
                <input id="customer_name" name="customer_name" value="{{ old('customer_name') }}" class="input" required>
                @error('customer_name')<p class="input-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="transaction_date">Tanggal & waktu</label>
                <input id="transaction_date" name="transaction_date" type="datetime-local" value="{{ old('transaction_date', now()->format('Y-m-d\TH:i')) }}" class="input" required>
                @error('transaction_date')<p class="input-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <div class="mb-2 flex items-center justify-between">
                <label class="label !mb-0">Layanan yang digunakan</label>
                <button type="button" id="add-row" class="btn btn-secondary btn-sm">+ Tambah layanan</button>
            </div>
            <div id="rows" class="space-y-2"></div>
            @foreach (collect($errors->get('items*'))->flatten()->unique() as $msg)
                <p class="input-error">{{ $msg }}</p>
            @endforeach
        </div>

        <div>
            <label class="label" for="notes">Catatan (opsional)</label>
            <input id="notes" name="notes" value="{{ old('notes') }}" class="input">
            @error('notes')<p class="input-error">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="card h-fit space-y-4 p-6">
        <div>
            <label class="label" for="payment_method">Metode pembayaran</label>
            <select id="payment_method" name="payment_method" class="input" required>
                @foreach (\App\Models\Transaction::PAYMENT_METHODS as $m)
                    <option value="{{ $m }}" @selected(old('payment_method') === $m)>{{ $m }}</option>
                @endforeach
            </select>
            @error('payment_method')<p class="input-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="label" for="status">Status pembayaran</label>
            <select id="status" name="status" class="input" required>
                <option value="lunas" @selected(old('status', 'lunas') === 'lunas')>Lunas</option>
                <option value="pending" @selected(old('status') === 'pending')>Menunggu Pembayaran</option>
            </select>
            @error('status')<p class="input-error">{{ $message }}</p>@enderror
        </div>

        <div class="rounded-lg bg-teal-50 p-4">
            <p class="text-xs font-medium uppercase text-teal-700">Total pembayaran</p>
            <p id="grand-total" class="text-2xl font-bold text-teal-800">Rp 0</p>
        </div>

        <button class="btn btn-primary w-full">Simpan Transaksi</button>
        <a href="{{ route('transactions.index') }}" class="btn btn-secondary w-full">Batal</a>
    </div>
</form>
@endsection

@push('scripts')
<script>
    // Harga hanya untuk tampilan; server menghitung ulang total dari harga di database.
    const services = @json($services->map(fn ($s) => ['id' => $s->id, 'name' => $s->name, 'price' => (float) $s->price])->values());
    const oldItems = @json(old('items', [['service_id' => '', 'quantity' => 1]]));

    const rowsEl = document.getElementById('rows');
    const totalEl = document.getElementById('grand-total');
    const rupiah = (n) => 'Rp ' + new Intl.NumberFormat('id-ID').format(n);
    let counter = 0;

    function addRow(item = {}) {
        const i = counter++;
        const options = services.map((s) =>
            `<option value="${s.id}" ${String(item.service_id) === String(s.id) ? 'selected' : ''}>${s.name} — ${rupiah(s.price)}</option>`
        ).join('');

        const row = document.createElement('div');
        row.className = 'item-row grid grid-cols-12 items-center gap-2';
        row.innerHTML = `
            <select name="items[${i}][service_id]" class="input col-span-12 sm:col-span-6">
                <option value="">— Pilih layanan —</option>${options}
            </select>
            <input type="number" min="1" max="99" name="items[${i}][quantity]" value="${item.quantity || 1}" class="input col-span-4 sm:col-span-2">
            <div class="subtotal col-span-6 text-right text-sm font-semibold sm:col-span-3">Rp 0</div>
            <button type="button" class="remove col-span-2 rounded-lg border border-slate-300 py-2 text-sm text-rose-600 hover:bg-rose-50 sm:col-span-1">✕</button>`;
        rowsEl.appendChild(row);
        recalc();
    }

    function recalc() {
        let total = 0;
        rowsEl.querySelectorAll('.item-row').forEach((row) => {
            const service = services.find((s) => String(s.id) === row.querySelector('select').value);
            const qty = parseInt(row.querySelector('input').value, 10) || 0;
            const subtotal = service ? service.price * qty : 0;
            row.querySelector('.subtotal').textContent = rupiah(subtotal);
            total += subtotal;
        });
        totalEl.textContent = rupiah(total);
    }

    rowsEl.addEventListener('input', recalc);
    rowsEl.addEventListener('change', recalc);
    rowsEl.addEventListener('click', (e) => {
        if (e.target.classList.contains('remove')) {
            if (rowsEl.querySelectorAll('.item-row').length > 1) {
                e.target.closest('.item-row').remove();
                recalc();
            }
        }
    });
    document.getElementById('add-row').addEventListener('click', () => addRow());

    Object.values(oldItems).forEach((item) => addRow(item));
</script>
@endpush
