<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Appraisal;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total' => Employee::count(),
            'aktif' => Employee::where('status', 'aktif')->count(),
            'nonaktif' => Employee::where('status', 'nonaktif')->count(),
            'departemen' => Employee::whereNotNull('departemen')->distinct('departemen')->count('departemen'),
            'penilaian' => Appraisal::count(),
        ];

        $recentEmployees = Employee::query()
            ->latest()
            ->limit(5)
            ->get();

        $departmentSummary = Employee::query()
            ->selectRaw("COALESCE(departemen, 'Tanpa Departemen') as nama_departemen, COUNT(*) as total")
            ->groupByRaw("COALESCE(departemen, 'Tanpa Departemen')")
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $monthlyAppraisals = Appraisal::query()
            ->whereYear('periode', now()->year)
            ->get()
            ->groupBy(fn (Appraisal $appraisal) => $appraisal->periode->format('m'))
            ->map->count();

        $monthlyAppraisalTotals = collect(range(1, 12))
            ->map(fn (int $month) => (int) ($monthlyAppraisals[str_pad((string) $month, 2, '0', STR_PAD_LEFT)] ?? 0))
            ->values();

        return view('dashboard', compact('stats', 'recentEmployees', 'departmentSummary', 'monthlyAppraisalTotals'));
    }
}
