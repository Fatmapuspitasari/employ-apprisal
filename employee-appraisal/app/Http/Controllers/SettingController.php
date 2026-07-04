<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        return view('settings.index', [
            'settings' => session('settings', [
                'company_name' => 'Employee Appraisal',
                'period' => 'Bulanan',
                'minimum_score' => 70,
            ]),
        ]);
    }

    public function update(Request $request)
    {
        $settings = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'period' => ['required', 'string', 'max:50'],
            'minimum_score' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        session(['settings' => $settings]);

        return back()->with('success', 'Pengaturan berhasil disimpan untuk sesi ini.');
    }
}
