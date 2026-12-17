<?php

namespace App\Http\Controllers;

use App\Models\SalaryMonth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SalaryMonthController extends Controller
{
    public function index(): View
    {
        $months = SalaryMonth::withCount('salaries')->orderByDesc('id')->get();

        return view('salary-months.index', compact('months'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['monthName' => strtolower(trim((string) $request->input('monthName')))]);

        $data = $request->validate([
            'monthName' => [
                'required',
                'regex:/^(jan|feb|mar|apr|may|jun|jul|aug|sep|oct|nov|dec)-\d{4}$/',
                'unique:salaryMonths,monthName',
            ],
        ], [
            'monthName.regex'  => 'Month must look like nov-2026 (three-letter month, a dash, the year).',
            'monthName.unique' => 'That month already exists.',
        ]);

        SalaryMonth::create(['monthName' => $data['monthName'], 'openned' => true]);

        return redirect()->route('salary-months.index')->with('ok', "Month {$data['monthName']} created and opened.");
    }

    public function toggle(SalaryMonth $month): RedirectResponse
    {
        $month->update(['openned' => ! $month->openned]);

        return redirect()->route('salary-months.index')
            ->with('ok', "Month {$month->monthName} is now " . ($month->openned ? 'open.' : 'closed.'));
    }

    /** Admin only (see routes). */
    public function destroy(SalaryMonth $month): RedirectResponse
    {
        $month->delete(); // its salary rows are removed by the database (cascade)

        return redirect()->route('salary-months.index')->with('ok', 'Month deleted together with its salary records.');
    }
}
