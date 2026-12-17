<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Department;
use App\Models\EmpSalary;
use App\Models\Employee;
use App\Models\JobTitle;
use App\Models\SalaryMonth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SalaryEditorController extends Controller
{
    public function index(Request $request): View
    {
        $months = SalaryMonth::orderByDesc('id')->get();
        $month = $months->firstWhere('id', $request->integer('month')) ?? $months->first();

        $filters = [
            'q'          => trim((string) $request->input('q', '')),
            'branch'     => $request->integer('branch'),
            'department' => $request->integer('department'),
            'job'        => $request->integer('job'),
            'month'      => $month?->id,
        ];

        $employees = collect();
        $salaries = collect();
        if ($month) {
            $employees = Employee::with(['branch', 'department', 'jobTitle'])
                ->when($filters['q'] !== '', fn ($q) => $q->where('full_name', 'like', '%' . addcslashes($filters['q'], '%_\\') . '%'))
                ->when($filters['branch'], fn ($q, $v) => $q->where('branch_id', $v))
                ->when($filters['department'], fn ($q, $v) => $q->where('department_id', $v))
                ->when($filters['job'], fn ($q, $v) => $q->where('job_title_id', $v))
                ->orderBy('full_name')
                ->get();

            $salaries = EmpSalary::where('salaryMonthID', $month->id)
                ->whereIn('empID', $employees->pluck('id'))
                ->pluck('salaryAmount', 'empID');
        }

        return view('salary-editor.index', [
            'months'      => $months,
            'month'       => $month,
            'filters'     => $filters,
            'employees'   => $employees,
            'salaries'    => $salaries,
            'branches'    => Branch::orderBy('name')->get(),
            'departments' => Department::orderBy('name')->get(),
            'jobs'        => JobTitle::orderBy('name')->get(),
        ]);
    }

    public function save(Request $request): RedirectResponse
    {
        $request->validate([
            'month'    => ['required', 'integer', 'exists:salaryMonths,id'],
            'amount'   => ['nullable', 'array'],
            'amount.*' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
        ], [
            'amount.*.numeric' => 'Salaries must be numbers.',
            'amount.*.min'     => 'Salaries cannot be negative.',
            'amount.*.max'     => 'A salary value is too large.',
        ]);

        $month = SalaryMonth::findOrFail($request->integer('month'));
        $back = redirect()->route('salary-editor.index', array_filter(
            $request->only(['q', 'branch', 'department', 'job', 'month']),
            fn ($v) => $v !== null && $v !== '' && $v !== '0'
        ));

        if (! $month->openned) {
            return $back->with('err', 'This month is closed. Re-open it in Salary Months to change salaries.');
        }

        $validIds = Employee::pluck('id')->flip();
        $saved = 0;

        DB::transaction(function () use ($request, $month, $validIds, &$saved) {
            foreach ((array) $request->input('amount', []) as $empId => $value) {
                if ($value === null || $value === '' || ! $validIds->has((int) $empId)) {
                    continue; // left empty: nothing to save
                }
                EmpSalary::updateOrCreate(
                    ['empID' => (int) $empId, 'salaryMonthID' => $month->id],
                    ['salaryAmount' => round((float) $value, 2)]
                );
                $saved++;
            }
        });

        return $back->with('ok', "$saved salary value(s) saved for {$month->monthName}.");
    }
}
