<?php

namespace App\Http\Controllers;

use App\Models\EmpSalary;
use App\Models\Employee;
use App\Models\SalaryMonth;
use App\Support\Xlsx;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;
use Illuminate\View\View;

/** Admin only: see the salaries of a month, export them to Excel and email them to employees. */
class MonthSalaryController extends Controller
{
    private function salaryRows(SalaryMonth $month)
    {
        return EmpSalary::with(['employee.branch', 'employee.department', 'employee.jobTitle'])
            ->where('salaryMonthID', $month->id)
            ->get()
            ->sortBy(fn ($s) => mb_strtolower($s->employee->full_name))
            ->values();
    }

    public function index(Request $request): View
    {
        $months = SalaryMonth::orderByDesc('id')->get();
        $month = $months->firstWhere('id', $request->integer('month')) ?? $months->first();

        $rows = $month ? $this->salaryRows($month) : collect();
        $total = (float) $rows->sum('salaryAmount');
        $missing = $month ? max(0, Employee::count() - $rows->count()) : 0;

        return view('month-salary.index', compact('months', 'month', 'rows', 'total', 'missing'));
    }

    public function export(SalaryMonth $month): BinaryFileResponse
    {
        $rows = $this->salaryRows($month)
            ->map(fn ($s) => [$s->employee->full_name, (float) $s->salaryAmount])
            ->all();

        return Xlsx::download("salary-{$month->monthName}.xlsx", $month->monthName, ['Employee full name', 'Salary'], $rows);
    }

    public function email(Request $request, SalaryMonth $month): RedirectResponse
    {
        set_time_limit(0);

        $rows = $this->salaryRows($month);
        if ($request->filled('emp')) {
            $rows = $rows->where('empID', $request->integer('emp'))->values();
        }

        $sent = 0;
        $failed = [];
        foreach ($rows as $row) {
            $emp = $row->employee;
            $body = "Hello {$emp->full_name},\n\n"
                . "Your salary for {$month->monthName} is " . number_format((float) $row->salaryAmount, 2) . ".\n\n"
                . 'Regards,' . "\n" . config('app.name');
            try {
                Mail::raw($body, function ($message) use ($emp, $month) {
                    $message->to($emp->email, $emp->full_name)->subject("Your salary for {$month->monthName}");
                });
                $sent++;
            } catch (Throwable $e) {
                $failed[] = $emp->full_name . ' (' . $e->getMessage() . ')';
            }
        }

        $back = redirect()->route('month-salary.index', ['month' => $month->id]);

        if (! $rows->count()) {
            return $back->with('err', 'No employees with a salary were found to email.');
        }
        if ($failed) {
            $back->with('err', 'Failed: ' . implode('; ', array_slice($failed, 0, 5)) . (count($failed) > 5 ? ' ...' : ''));
        }
        if ($sent) {
            $note = in_array(config('mail.default'), ['log', 'array'], true)
                ? " MAIL_MAILER is '" . config('mail.default') . "', so nothing was really sent: see storage/logs/laravel.log. Set the SMTP details in .env to send real emails."
                : '';
            $back->with('ok', "$sent email(s) handled." . $note);
        }

        return $back;
    }
}
