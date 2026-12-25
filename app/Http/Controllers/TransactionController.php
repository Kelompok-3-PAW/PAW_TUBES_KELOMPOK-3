<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TransactionController extends Controller
{
    /** Riwayat transaksi + pencarian, filter, dan urutan. */
    public function index(Request $request): View
    {
        $user = $request->user();

        $query = Transaction::query()->with(['branch', 'user'])->visibleTo($user);

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                  ->orWhere('invoice_number', 'like', "%{$search}%");
            });
        }

        if (array_key_exists($request->query('status'), Transaction::STATUSES)) {
            $query->where('status', $request->query('status'));
        }

        if (in_array($request->query('payment_method'), Transaction::PAYMENT_METHODS, true)) {
            $query->where('payment_method', $request->query('payment_method'));
        }

        if ($user->isAdmin() && $request->filled('branch_id')) {
            $query->where('branch_id', $request->query('branch_id'));
        }

        if ($request->filled('service_id')) {
            $serviceId = $request->query('service_id');
            $query->whereHas('details', fn ($d) => $d->where('service_id', $serviceId));
        }

        if ($request->filled('from')) {
            $query->whereDate('transaction_date', '>=', $request->query('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('transaction_date', '<=', $request->query('to'));
        }

        $sort = in_array($request->query('sort'), ['transaction_date', 'total', 'customer_name', 'invoice_number'], true)
            ? $request->query('sort') : 'transaction_date';
        $dir = $request->query('dir') === 'asc' ? 'asc' : 'desc';

        $transactions = $query->orderBy($sort, $dir)->orderByDesc('id')->paginate(10)->withQueryString();

        return view('transactions.index', [
            'transactions' => $transactions,
            'branches' => $user->isAdmin() ? Branch::orderBy('name')->get() : collect(),
            'services' => Service::orderBy('name')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        abort_if(! $request->user()->branch_id, 403, 'Akun Anda belum terhubung ke cabang.');

        return view('transactions.create', [
            'services' => Service::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_if(! $user->branch_id, 403, 'Akun Anda belum terhubung ke cabang.');

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'payment_method' => ['required', Rule::in(Transaction::PAYMENT_METHODS)],
            'transaction_date' => ['required', 'date', 'before_or_equal:now'],
            'status' => ['required', Rule::in(['pending', 'lunas'])],
            'notes' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.service_id' => [
                'required', 'distinct',
                Rule::exists('services', 'id')->where('is_active', true)->withoutTrashed(),
            ],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        // Harga selalu diambil dari database, bukan dari input form (anti manipulasi harga)
        $services = Service::whereIn('id', collect($data['items'])->pluck('service_id'))->get()->keyBy('id');

        $transaction = DB::transaction(function () use ($data, $user, $services) {
            $total = 0;
            $rows = [];

            foreach ($data['items'] as $item) {
                $service = $services[$item['service_id']];
                $qty = (int) $item['quantity'];
                $price = (float) $service->price;
                $subtotal = $price * $qty;
                $total += $subtotal;

                $rows[] = [
                    'service_id' => $service->id,
                    'quantity' => $qty,
                    'price' => $price,
                    'subtotal' => $subtotal,
                ];
            }

            $transaction = Transaction::create([
                'branch_id' => $user->branch_id,
                'user_id' => $user->id,
                'customer_name' => $data['customer_name'],
                'payment_method' => $data['payment_method'],
                'transaction_date' => $data['transaction_date'],
                'status' => $data['status'],
                'notes' => $data['notes'] ?? null,
                'total' => $total,
            ]);

            $transaction->update([
                'invoice_number' => Transaction::makeInvoiceNumber($transaction->transaction_date, $transaction->id),
            ]);

            $transaction->details()->createMany($rows);

            return $transaction;
        });

        return redirect()->route('transactions.show', $transaction)
            ->with('success', 'Transaksi berhasil dicatat.');
    }

    public function show(Request $request, Transaction $transaction): View
    {
        $this->authorizeBranch($request->user(), $transaction);

        $transaction->load(['branch', 'user', 'details.service']);

        return view('transactions.show', compact('transaction'));
    }

    /**
     * Alur status: pending -> lunas, pending/lunas -> batal.
     * Staf hanya boleh membatalkan transaksi pending; admin boleh membatalkan transaksi lunas.
     */
    public function updateStatus(Request $request, Transaction $transaction): RedirectResponse
    {
        $user = $request->user();
        $this->authorizeBranch($user, $transaction);

        $new = $request->validate([
            'status' => ['required', Rule::in(['lunas', 'batal'])],
        ])['status'];

        if ($transaction->status === 'batal') {
            return back()->with('error', 'Transaksi yang sudah dibatalkan tidak dapat diubah.');
        }

        if ($new === 'lunas' && $transaction->status !== 'pending') {
            return back()->with('error', 'Hanya transaksi yang menunggu pembayaran yang dapat ditandai lunas.');
        }

        if ($new === 'batal' && ! $user->isAdmin() && $transaction->status !== 'pending') {
            return back()->with('error', 'Hanya admin pusat yang dapat membatalkan transaksi yang sudah lunas.');
        }

        $transaction->update(['status' => $new]);

        return back()->with('success', $new === 'lunas' ? 'Transaksi ditandai lunas.' : 'Transaksi dibatalkan.');
    }

    private function authorizeBranch(User $user, Transaction $transaction): void
    {
        abort_if(
            ! $user->isAdmin() && $transaction->branch_id !== $user->branch_id,
            403,
            'Transaksi ini bukan milik cabang Anda.'
        );
    }
}