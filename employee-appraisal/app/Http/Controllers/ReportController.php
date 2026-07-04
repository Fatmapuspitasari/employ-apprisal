<?php

namespace App\Http\Controllers;

use App\Models\Appraisal;
use App\Models\Employee;

class ReportController extends Controller
{
    public function index()
    {
        $topEmployees = Appraisal::with('employee')
            ->orderByDesc('skor')
            ->latest('periode')
            ->limit(10)
            ->get();

        $stats = [
            'employees' => Employee::count(),
            'appraisals' => Appraisal::count(),
            'average_score' => round((float) Appraisal::avg('skor'), 1),
            'best_score' => Appraisal::max('skor') ?? 0,
        ];

        return view('reports.index', compact('stats', 'topEmployees'));
    }
}
