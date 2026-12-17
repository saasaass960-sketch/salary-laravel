<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use App\Models\JobTitle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        return view('employees.index', [
            'employees'   => Employee::with(['branch', 'department', 'jobTitle'])->orderBy('full_name')->get(),
            'branches'    => Branch::orderBy('name')->get(),
            'jobs'        => JobTitle::orderBy('name')->get(),
            'departments' => Department::orderBy('name')->get(),
            'edit'        => $request->filled('edit') ? Employee::find($request->integer('edit')) : null,
        ]);
    }

    private function rules(): array
    {
        return [
            'full_name'     => ['required', 'string', 'max:150'],
            'email'         => ['required', 'email', 'max:150'],
            'branch_id'     => ['required', 'exists:branches,id'],
            'job_title_id'  => ['required', 'exists:job_titles,id'],
            'department_id' => ['required', 'exists:departments,id'],
        ];
    }

    public function store(Request $request): RedirectResponse
    {
        Employee::create($request->validate($this->rules()));

        return redirect()->route('employees.index')->with('ok', 'Employee added.');
    }

    public function update(Request $request, Employee $employee): RedirectResponse
    {
        $employee->update($request->validate($this->rules()));

        return redirect()->route('employees.index')->with('ok', 'Employee updated.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $employee->delete(); // salary rows are removed by the database (cascade)

        return redirect()->route('employees.index')->with('ok', 'Employee deleted (their salary records were deleted too).');
    }
}
