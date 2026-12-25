<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $now = now();
        $monthStart = $now->copy()->startOfMonth();
        $monthEnd = $now->copy()->endOfMonth();

        // Semua query dibatasi sesuai hak akses (admin: semua cabang, staf: cabang sendiri)
        $base = fn () => Transaction::query()->visibleTo($user);

        $todayRevenue = $base()->lunas()->whereDate('transaction_date', $now->toDateString())->sum('total');
        $todayCount = $base()->lunas()->whereDate('transaction_date', $now->toDateString())->count();
        $monthRevenue = $base()->lunas()->whereBetween('transaction_date', [$monthStart, $monthEnd])->sum('total');
        $monthCount = $base()->lunas()->whereBetween('transaction_date', [$monthStart, $monthEnd])->count();
        $pendingCount = $base()->where('status', 'pending')->count();

        // Pendapatan 7 hari terakhir
        $from = $now->copy()->subDays(6)->startOfDay();
        $perDay = $base()->lunas()
            ->where('transaction_date', '>=', $from)
            ->get(['transaction_date', 'total'])
            ->groupBy(fn ($t) => $t->transaction_date->toDateString())
            ->map(fn ($group) => (float) $group->sum('total'));

        $chart = [];
        for ($i = 0; $i < 7; $i++) {
            $day = $from->copy()->addDays($i);
            $chart[] = [
                'label' => $day->translatedFormat('D, d M'),
                'value' => $perDay[$day->toDateString()] ?? 0,
            ];
        }
        $chartMax = max(1, max(array_column($chart, 'value')));

        // Pendapatan per cabang bulan ini (khusus admin)
        $branchRevenue = collect();
        if ($user->isAdmin()) {
            $sums = Transaction::query()->lunas()
                ->whereBetween('transaction_date', [$monthStart, $monthEnd])
                ->selectRaw('branch_id, COUNT(*) as trx_count, SUM(total) as revenue')
                ->groupBy('branch_id')
                ->get()
                ->keyBy('branch_id');

            $branchRevenue = Branch::withTrashed()->orderBy('id')->get()
                ->filter(fn ($branch) => is_null($branch->deleted_at) || $sums->has($branch->id))
                ->map(function ($branch) use ($sums) {
                $row = $sums->get($branch->id);
                return (object) [
                    'name' => $branch->name,
                    'count' => $row->trx_count ?? 0,
                    'revenue' => (float) ($row->revenue ?? 0),
                ];
            });
        }

        // Layanan terlaris bulan ini
        $topServices = TransactionDetail::query()
            ->join('transactions', 'transactions.id', '=', 'transaction_details.transaction_id')
            ->where('transactions.status', 'lunas')
            ->whereBetween('transactions.transaction_date', [$monthStart, $monthEnd])
            ->when(! $user->isAdmin(), fn ($q) => $q->where('transactions.branch_id', $user->branch_id))
            ->selectRaw('transaction_details.service_id, SUM(transaction_details.quantity) as qty, SUM(transaction_details.subtotal) as revenue')
            ->groupBy('transaction_details.service_id')
            ->orderByDesc('revenue')
            ->limit(5)
            ->with('service')
            ->get();

        $recent = $base()->with(['branch', 'user'])->latest('transaction_date')->limit(6)->get();

        return view('dashboard', compact(
            'todayRevenue', 'todayCount', 'monthRevenue', 'monthCount', 'pendingCount',
            'chart', 'chartMax', 'branchRevenue', 'topServices', 'recent'
        ));
    }
}
