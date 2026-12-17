@extends('layouts.app')

@section('title', 'Month Salary')

@section('content')
<div class="card">
    <h2>Month salary</h2>

    @if ($months->isEmpty())
        <p class="muted">There are no salary months yet. Create one in <a href="{{ route('salary-months.index') }}">Salary Months</a>.</p>
    @else
        <form method="get" action="{{ route('month-salary.index') }}" class="inline">
            <label>Salary month
                <select name="month" onchange="this.form.submit()">
                    @foreach ($months as $m)
                        <option value="{{ $m->id }}" @selected($month && $m->id === $month->id)>
                            {{ $m->monthName }}{{ $m->openned ? '' : ' (closed)' }}
                        </option>
                    @endforeach
                </select>
            </label>
            <noscript><button class="btn" type="submit">Show</button></noscript>
        </form>
    @endif
</div>

@if ($month)
    <div class="card">
        <h2>
            {{ $month->monthName }}
            <span class="badge {{ $month->openned ? 'open' : 'closed' }}">{{ $month->openned ? 'Open' : 'Closed' }}</span>
        </h2>
        <p>
            <b>{{ $rows->count() }}</b> salaries &middot; total <b>{{ number_format($total, 2) }}</b>
            @if ($missing > 0)
                &middot; <span class="muted">{{ $missing }} employee(s) have no salary entered for this month</span>
            @endif
        </p>

        @if ($rows->isNotEmpty())
            <div class="buttons">
                <a class="btn" href="{{ route('month-salary.export', $month) }}">Export to Excel</a>
                <form method="post" action="{{ route('month-salary.email', $month) }}"
                      onsubmit="return confirm('Send the salary email to all {{ $rows->count() }} employees?')">
                    @csrf
                    <button class="btn secondary" type="submit">Email everyone</button>
                </form>
            </div>
        @endif

        <div class="scroll">
            <table>
                <thead>
                <tr><th>Full name</th><th>Branch</th><th>Department</th><th>Job</th><th class="num">Salary</th><th class="actions">Email</th></tr>
                </thead>
                <tbody>
                @forelse ($rows as $r)
                    <tr>
                        <td>{{ $r->employee->full_name }}</td>
                        <td>{{ $r->employee->branch->name }}</td>
                        <td>{{ $r->employee->department->name }}</td>
                        <td>{{ $r->employee->jobTitle->name }}</td>
                        <td class="num">{{ number_format((float) $r->salaryAmount, 2) }}</td>
                        <td class="actions">
                            <form method="post" action="{{ route('month-salary.email', $month) }}">
                                @csrf
                                <input type="hidden" name="emp" value="{{ $r->empID }}">
                                <button class="btn small secondary" type="submit" title="{{ $r->employee->email }}">Send</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="muted">No salaries entered for this month yet.</td></tr>
                @endforelse
                </tbody>
                @if ($rows->isNotEmpty())
                    <tfoot><tr><th colspan="4">Total</th><th class="num">{{ number_format($total, 2) }}</th><th></th></tr></tfoot>
                @endif
            </table>
        </div>
    </div>
@endif
@endsection
