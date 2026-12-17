@extends('layouts.app')

@section('title', 'Salary Editor')

@section('content')
<div class="card">
    <h2>Search employees</h2>

    @if ($months->isEmpty())
        <p class="muted">There are no salary months yet. Create one in <a href="{{ route('salary-months.index') }}">Salary Months</a>.</p>
    @else
        <form method="get" action="{{ route('salary-editor.index') }}" class="grid">
            <label>Part of full name
                <input name="q" value="{{ $filters['q'] }}" placeholder="e.g. ahmed">
            </label>
            <label>Branch
                <select name="branch">
                    <option value="0">All</option>
                    @foreach ($branches as $b)
                        <option value="{{ $b->id }}" @selected($filters['branch'] === $b->id)>{{ $b->name }}</option>
                    @endforeach
                </select>
            </label>
            <label>Department
                <select name="department">
                    <option value="0">All</option>
                    @foreach ($departments as $d)
                        <option value="{{ $d->id }}" @selected($filters['department'] === $d->id)>{{ $d->name }}</option>
                    @endforeach
                </select>
            </label>
            <label>Job
                <select name="job">
                    <option value="0">All</option>
                    @foreach ($jobs as $j)
                        <option value="{{ $j->id }}" @selected($filters['job'] === $j->id)>{{ $j->name }}</option>
                    @endforeach
                </select>
            </label>
            <label>Salary month
                <select name="month">
                    @foreach ($months as $m)
                        <option value="{{ $m->id }}" @selected($month && $m->id === $month->id)>
                            {{ $m->monthName }}{{ $m->openned ? '' : ' (closed)' }}
                        </option>
                    @endforeach
                </select>
            </label>
            <div class="buttons">
                <button class="btn" type="submit">Search</button>
                <a class="btn secondary" href="{{ route('salary-editor.index') }}">Reset</a>
            </div>
        </form>
    @endif
</div>

@if ($month)
    <div class="card">
        <h2>
            Salaries for {{ $month->monthName }} ({{ $employees->count() }} employee{{ $employees->count() === 1 ? '' : 's' }})
            <span class="badge {{ $month->openned ? 'open' : 'closed' }}">{{ $month->openned ? 'Open' : 'Closed' }}</span>
        </h2>
        @unless ($month->openned)
            <p class="muted">This month is closed, so salaries are read-only.</p>
        @endunless

        <form method="post" action="{{ route('salary-editor.save') }}">
            @csrf
            @foreach (['q', 'branch', 'department', 'job', 'month'] as $key)
                <input type="hidden" name="{{ $key }}" value="{{ $filters[$key] }}">
            @endforeach

            <div class="scroll">
                <table>
                    <thead><tr><th>Full name</th><th>Branch</th><th>Department</th><th>Job</th><th>Salary</th></tr></thead>
                    <tbody>
                    @forelse ($employees as $e)
                        <tr>
                            <td>{{ $e->full_name }}</td>
                            <td>{{ $e->branch->name }}</td>
                            <td>{{ $e->department->name }}</td>
                            <td>{{ $e->jobTitle->name }}</td>
                            <td>
                                @if ($month->openned)
                                    <input class="amount" type="number" step="0.01" min="0" placeholder="not set"
                                           name="amount[{{ $e->id }}]"
                                           value="{{ old('amount.' . $e->id, $salaries->has($e->id) ? number_format((float) $salaries[$e->id], 2, '.', '') : '') }}">
                                @elseif ($salaries->has($e->id))
                                    {{ number_format((float) $salaries[$e->id], 2) }}
                                @else
                                    <span class="muted">not set</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="muted">No employees match your search.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            @if ($month->openned && $employees->isNotEmpty())
                <div class="buttons"><button class="btn" type="submit">Save salaries</button></div>
            @endif
        </form>
    </div>
@endif
@endsection
