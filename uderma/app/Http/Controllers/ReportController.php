<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        return view('reports.index', $this->build($request) + [
            'branches' => Branch::orderBy('name')->get(),
        ]);
    }

    public function print(Request $request): View
    {
        return view('reports.print', $this->build($request));
    }

    public function csv(Request $request): StreamedResponse
    {
        $report = $this->build($request);
        $filename = 'laporan-pendapatan-' . $report['period'] . '-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($report) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8
            $sep = ';';                    // pemisah ; agar terbuka rapi di Excel regional Indonesia

            fputcsv($out, ['Laporan Pendapatan Klinik Uderma'], $sep);
            fputcsv($out, ['Periode', $report['from']->format('d/m/Y') . ' - ' . $report['to']->format('d/m/Y')], $sep);
            fputcsv($out, ['Jenis', ucfirst($report['period'])], $sep);
            fputcsv($out, ['Cabang', $report['branchName']], $sep);
            fputcsv($out, [], $sep);

            fputcsv($out, ['Periode', 'Cabang', 'Jumlah Transaksi', 'Total Pendapatan'], $sep);
            foreach ($report['matrix'] as $row) {
                fputcsv($out, [$row['label'], $row['branch'], $row['count'], (int) round($row['total'])], $sep);
            }

            fputcsv($out, [], $sep);
            fputcsv($out, ['TOTAL', '', $report['totalCount'], (int) round($report['totalRevenue'])], $sep);
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Menyusun data laporan: pendapatan hanya dari transaksi berstatus "lunas".
     * Pengelompokan dilakukan di PHP supaya tidak bergantung pada fungsi tanggal MySQL.
     */
    private function build(Request $request): array
    {
        $request->validate([
            'period' => ['nullable', 'in:harian,bulanan'],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $period = $request->query('period') === 'bulanan' ? 'bulanan' : 'harian';

        $from = $request->filled('from')
            ? Carbon::parse($request->query('from'))->startOfDay()
            : ($period === 'bulanan' ? now()->startOfYear() : now()->startOfMonth());

        $to = $request->filled('to')
            ? Carbon::parse($request->query('to'))->endOfDay()
            : now()->endOfDay();

        $branchId = $request->query('branch_id');
        $branches = Branch::withTrashed()->orderBy('id')->get()->keyBy('id');

        $transactions = Transaction::query()->lunas()
            ->whereBetween('transaction_date', [$from, $to])
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->orderBy('transaction_date')
            ->get(['id', 'branch_id', 'total', 'transaction_date']);

        $fmt = $period === 'bulanan' ? 'Y-m' : 'Y-m-d';
        $label = fn (string $key) => $period === 'bulanan'
            ? Carbon::parse($key . '-01')->translatedFormat('F Y')
            : Carbon::parse($key)->translatedFormat('d F Y');

        // Rekap per periode
        $rows = $transactions
            ->groupBy(fn ($t) => $t->transaction_date->format($fmt))
            ->map(fn ($group, $key) => [
                'key' => $key,
                'label' => $label($key),
                'count' => $group->count(),
                'total' => (float) $group->sum('total'),
            ])
            ->sortKeys()
            ->values();

        // Rekap per periode x cabang (untuk CSV)
        $matrix = [];
        foreach ($transactions->groupBy(fn ($t) => $t->transaction_date->format($fmt))->sortKeys() as $key => $group) {
            foreach ($group->groupBy('branch_id') as $bid => $bGroup) {
                $matrix[] = [
                    'label' => $label($key),
                    'branch' => $branches[$bid]->name ?? '-',
                    'count' => $bGroup->count(),
                    'total' => (float) $bGroup->sum('total'),
                ];
            }
        }

        // Rekap per cabang
        $perBranch = $transactions->groupBy('branch_id')->map(fn ($group, $bid) => [
            'name' => $branches[$bid]->name ?? '-',
            'count' => $group->count(),
            'total' => (float) $group->sum('total'),
        ])->sortByDesc('total')->values();

        $totalRevenue = (float) $transactions->sum('total');
        $totalCount = $transactions->count();

        return [
            'period' => $period,
            'from' => $from,
            'to' => $to,
            'branchId' => $branchId,
            'branchName' => $branchId ? ($branches[$branchId]->name ?? '-') : 'Semua cabang',
            'rows' => $rows,
            'matrix' => $matrix,
            'perBranch' => $perBranch,
            'totalRevenue' => $totalRevenue,
            'totalCount' => $totalCount,
            'average' => $totalCount > 0 ? $totalRevenue / $totalCount : 0,
            'maxRow' => max(1, (float) $rows->max('total')),
        ];
    }
}