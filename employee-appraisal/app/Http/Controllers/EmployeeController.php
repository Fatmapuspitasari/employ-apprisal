<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index()
    {
        $search = trim((string) request('search'));
        $status = request('status');
        $department = request('department');
        $position = request('position');
        $createdAt = request('created_at');

        $query = Employee::query()
            ->when($search !== '', function ($query) use ($search) {
                $keyword = '%'.mb_strtolower($search).'%';

                $query->where(function ($query) use ($keyword) {
                    $query
                        ->whereRaw('LOWER(nip) LIKE ?', [$keyword])
                        ->orWhereRaw('LOWER(nama) LIKE ?', [$keyword])
                        ->orWhereRaw('LOWER(COALESCE(email, \'\')) LIKE ?', [$keyword])
                        ->orWhereRaw('LOWER(jabatan) LIKE ?', [$keyword])
                        ->orWhereRaw('LOWER(COALESCE(departemen, \'\')) LIKE ?', [$keyword]);
                });
            })
            ->when(in_array($status, ['aktif', 'nonaktif'], true), fn ($query) => $query->where('status', $status))
            ->when($department, fn ($query) => $query->where('departemen', $department))
            ->when($position, fn ($query) => $query->where('jabatan', $position))
            ->when($createdAt, fn ($query) => $query->whereDate('created_at', $createdAt));

        $employees = (clone $query)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => Employee::count(),
            'aktif' => Employee::where('status', 'aktif')->count(),
            'nonaktif' => Employee::where('status', 'nonaktif')->count(),
        ];

        $departments = Employee::whereNotNull('departemen')->where('departemen', '!=', '')->distinct()->orderBy('departemen')->pluck('departemen');
        $positions = Employee::whereNotNull('jabatan')->where('jabatan', '!=', '')->distinct()->orderBy('jabatan')->pluck('jabatan');

        return view('employees.index', compact('employees', 'stats', 'search', 'status', 'department', 'position', 'createdAt', 'departments', 'positions'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        Employee::create($this->validatedEmployee($request));

        return redirect()
            ->route('employees.index')
            ->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $employee->update($this->validatedEmployee($request, $employee));

        return redirect()
            ->route('employees.index')
            ->with('success', 'Data pegawai berhasil diperbarui.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()
            ->route('employees.index')
            ->with('success', 'Data pegawai berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        $file = fopen($request->file('file')->getRealPath(), 'r');
        $header = fgetcsv($file);
        $created = 0;
        $updated = 0;

        while (($row = fgetcsv($file)) !== false) {
            $data = array_combine($header, $row);

            if (! $data || empty($data['nip']) || empty($data['nama']) || empty($data['jabatan'])) {
                continue;
            }

            $employee = Employee::updateOrCreate(
                ['nip' => trim($data['nip'])],
                [
                    'nama' => trim($data['nama']),
                    'email' => trim($data['email'] ?? '') ?: null,
                    'jabatan' => trim($data['jabatan']),
                    'departemen' => trim($data['departemen'] ?? '') ?: null,
                    'status' => in_array(($data['status'] ?? 'aktif'), ['aktif', 'nonaktif'], true) ? $data['status'] : 'aktif',
                ],
            );

            $employee->wasRecentlyCreated ? $created++ : $updated++;
        }

        fclose($file);

        return back()->with('success', "Import selesai. {$created} data baru, {$updated} data diperbarui.");
    }

    public function export()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="data-pegawai.csv"',
        ];

        return Response::stream(function () {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['nip', 'nama', 'email', 'jabatan', 'departemen', 'status']);

            Employee::orderBy('nama')->chunk(100, function ($employees) use ($output) {
                foreach ($employees as $employee) {
                    fputcsv($output, [
                        $employee->nip,
                        $employee->nama,
                        $employee->email,
                        $employee->jabatan,
                        $employee->departemen,
                        $employee->status,
                    ]);
                }
            });

            fclose($output);
        }, 200, $headers);
    }

    private function validatedEmployee(Request $request, ?Employee $employee = null): array
    {
        return $request->validate([
            'nip' => [
                'required',
                'string',
                'max:50',
                Rule::unique('employees', 'nip')->ignore($employee),
            ],
            'nama' => ['required', 'string', 'max:255'],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('employees', 'email')->ignore($employee),
            ],
            'jabatan' => ['required', 'string', 'max:255'],
            'departemen' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);
    }
}
