@extends('layouts.app')

@section('title', $cfg['plural'])

@section('content')
<div class="card">
    <h2>{{ $cfg['plural'] }}</h2>

    <form method="post" action="{{ route('lookups.store', $type) }}" class="inline">
        @csrf
        <input name="name" placeholder="New {{ strtolower($cfg['label']) }} name" maxlength="100" required>
        <button class="btn" type="submit">Add</button>
    </form>

    <table>
        <thead><tr><th>Name</th><th>Employees</th><th class="actions">Actions</th></tr></thead>
        <tbody>
        @forelse ($rows as $row)
            <tr>
                <td>
                    <form method="post" action="{{ route('lookups.update', [$type, $row->id]) }}" class="inline">
                        @csrf
                        @method('PUT')
                        <input name="name" value="{{ $row->name }}" maxlength="100" required>
                        <button class="btn small" type="submit">Save</button>
                    </form>
                </td>
                <td>{{ $row->employees_count }}</td>
                <td class="actions">
                    <form method="post" action="{{ route('lookups.destroy', [$type, $row->id]) }}"
                          onsubmit="return confirm('Delete this {{ strtolower($cfg['label']) }}?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn small danger" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="3" class="muted">Nothing yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
