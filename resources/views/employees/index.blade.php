@extends('layouts.app')

@section('title', 'Employees')

@section('content')
<div class="card">
    <h2>{{ $edit ? 'Edit employee' : 'Add employee' }}</h2>

    <form method="post" class="grid"
          action="{{ $edit ? route('employees.update', $edit) : route('employees.store') }}">
        @csrf
        @if ($edit) @method('PUT') @endif

        <label>Full name
            <input name="full_name" maxlength="150" required value="{{ old('full_name', $edit->full_name ?? '') }}">
        </label>
        <label>Email
            <input type="email" name="email" maxlength="150" required value="{{ old('email', $edit->email ?? '') }}">
        </label>
        <label>Branch
            <select name="branch_id" required>
                <option value="">Choose...</option>
                @foreach ($branches as $b)
                    <option value="{{ $b->id }}" @selected((int) old('branch_id', $edit->branch_id ?? 0) === $b->id)>{{ $b->name }}</option>
                @endforeach
            </select>
        </label>
        <label>Department
            <select name="department_id" required>
                <option value="">Choose...</option>
                @foreach ($departments as $d)
                    <option value="{{ $d->id }}" @selected((int) old('department_id', $edit->department_id ?? 0) === $d->id)>{{ $d->name }}</option>
                @endforeach
            </select>
        </label>
        <label>Job
            <select name="job_title_id" required>
                <option value="">Choose...</option>
                @foreach ($jobs as $j)
                    <option value="{{ $j->id }}" @selected((int) old('job_title_id', $edit->job_title_id ?? 0) === $j->id)>{{ $j->name }}</option>
                @endforeach
            </select>
        </label>
        <div class="buttons">
            <button class="btn" type="submit">{{ $edit ? 'Save changes' : 'Add employee' }}</button>
            @if ($edit)<a class="btn secondary" href="{{ route('employees.index') }}">Cancel</a>@endif
        </div>
    </form>
</div>

<div class="card">
    <h2>Employees ({{ $employees->count() }})</h2>
    <div class="scroll">
        <table>
            <thead>
            <tr><th>Full name</th><th>Email</th><th>Branch</th><th>Department</th><th>Job</th><th class="actions">Actions</th></tr>
            </thead>
            <tbody>
            @foreach ($employees as $e)
                <tr>
                    <td>{{ $e->full_name }}</td>
                    <td>{{ $e->email }}</td>
                    <td>{{ $e->branch->name }}</td>
                    <td>{{ $e->department->name }}</td>
                    <td>{{ $e->jobTitle->name }}</td>
                    <td class="actions">
                        <a class="btn small secondary" href="{{ route('employees.index', ['edit' => $e->id]) }}">Edit</a>
                        <form method="post" action="{{ route('employees.destroy', $e) }}"
                              onsubmit="return confirm('Delete this employee and all their salary records?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn small danger" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
