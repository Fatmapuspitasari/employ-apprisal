<?php

namespace App\Http\Controllers;

use App\Models\Employee;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Employee::query()
            ->selectRaw("COALESCE(NULLIF(departemen, ''), 'Tanpa Departemen') as nama_departemen")
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN status = 'aktif' THEN 1 ELSE 0 END) as aktif")
            ->selectRaw("SUM(CASE WHEN status = 'nonaktif' THEN 1 ELSE 0 END) as nonaktif")
            ->groupByRaw("COALESCE(NULLIF(departemen, ''), 'Tanpa Departemen')")
            ->orderBy('nama_departemen')
            ->get();

        return view('departments.index', compact('departments'));
    }
}
