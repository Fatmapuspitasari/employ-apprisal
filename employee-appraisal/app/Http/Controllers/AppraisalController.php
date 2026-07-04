<?php

namespace App\Http\Controllers;

use App\Models\Appraisal;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AppraisalController extends Controller
{
    public function index()
    {
        $appraisals = Appraisal::with('employee')
            ->latest('periode')
            ->paginate(10)
            ->withQueryString();

        return view('appraisals.index', compact('appraisals'));
    }

    public function create(Request $request)
    {
        $employees = Employee::orderBy('nama')->get();
        $selectedEmployee = $request->integer('employee_id') ?: null;

        return view('appraisals.create', compact('employees', 'selectedEmployee'));
    }

    public function store(Request $request)
    {
        Appraisal::create($this->validatedAppraisal($request));

        return redirect()
            ->route('appraisals.index')
            ->with('success', 'Data penilaian berhasil ditambahkan.');
    }

    public function edit(Appraisal $appraisal)
    {
        $employees = Employee::orderBy('nama')->get();

        return view('appraisals.edit', compact('appraisal', 'employees'));
    }

    public function update(Request $request, Appraisal $appraisal)
    {
        $appraisal->update($this->validatedAppraisal($request, $appraisal));

        return redirect()
            ->route('appraisals.index')
            ->with('success', 'Data penilaian berhasil diperbarui.');
    }

    public function destroy(Appraisal $appraisal)
    {
        $appraisal->delete();

        return redirect()
            ->route('appraisals.index')
            ->with('success', 'Data penilaian berhasil dihapus.');
    }

    private function validatedAppraisal(Request $request, ?Appraisal $appraisal = null): array
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'periode' => [
                'required',
                'date',
                Rule::unique('appraisals', 'periode')
                    ->where('employee_id', $request->input('employee_id'))
                    ->ignore($appraisal),
            ],
            'skor' => ['required', 'integer', 'min:0', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['predikat'] = match (true) {
            $validated['skor'] >= 90 => 'Sangat Baik',
            $validated['skor'] >= 80 => 'Baik',
            $validated['skor'] >= 70 => 'Cukup',
            default => 'Perlu Pembinaan',
        };

        return $validated;
    }
}
