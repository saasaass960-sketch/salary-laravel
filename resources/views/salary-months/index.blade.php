@extends('layouts.app')

@section('title', 'Salary Months')

@section('content')
<div class="card">
    <h2>Salary months</h2>
    <p class="muted">An <b>open</b> month accepts salary changes in the Salary Editor. A <b>closed</b> month is read-only.</p>

    <form method="post" action="{{ route('salary-months.store') }}" class="inline">
        @csrf
        <input name="monthName" value="{{ old('monthName') }}" placeholder="e.g. dec-2026"
               pattern="[A-Za-z]{3}-[0-9]{4}" maxlength="8" required>
        <button class="btn" type="submit">Add month</button>
    </form>

    <table>
        <thead><tr><th>Month</th><th>Status</th><th>Salaries entered</th><th class="actions">Actions</th></tr></thead>
        <tbody>
        @forelse ($months as $m)
            <tr>
                <td>{{ $m->monthName }}</td>
                <td><span class="badge {{ $m->openned ? 'open' : 'closed' }}">{{ $m->openned ? 'Open' : 'Closed' }}</span></td>
                <td>{{ $m->salaries_count }}</td>
                <td class="actions">
                    <form method="post" action="{{ route('salary-months.toggle', $m) }}">
                        @csrf
                        @method('PATCH')
                        <button class="btn small secondary" type="submit">{{ $m->openned ? 'Close' : 'Re-open' }}</button>
                    </form>
                    @if (auth()->user()->isAdmin())
                        <form method="post" action="{{ route('salary-months.destroy', $m) }}"
                              onsubmit="return confirm('Delete this month and ALL its salary records?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn small danger" type="submit">Delete</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="muted">No months yet. Add one above.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
