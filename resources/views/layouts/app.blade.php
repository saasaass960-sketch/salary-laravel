<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Salary Management') - {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
@auth
    @php
        $role = auth()->user()->role;
        $navItems = [
            ['Month Salary',   route('month-salary.index'),             ['admin']],
            ['Salary Editor',  route('salary-editor.index'),            ['admin', 'salaryEditor']],
            ['Salary Months',  route('salary-months.index'),            ['admin', 'salaryEditor']],
            ['Employees',      route('employees.index'),                ['admin']],
            ['Branches',       route('lookups.index', 'branches'),      ['admin']],
            ['Jobs',           route('lookups.index', 'jobs'),          ['admin']],
            ['Departments',    route('lookups.index', 'departments'),   ['admin']],
        ];
    @endphp
    <header class="top">
        <div class="brand">{{ config('app.name') }}</div>
        <nav>
            @foreach ($navItems as [$label, $url, $roles])
                @if (in_array($role, $roles, true))
                    <a href="{{ $url }}" @class(['active' => url()->current() === $url])>{{ $label }}</a>
                @endif
            @endforeach
        </nav>
        <div class="who">
            {{ auth()->user()->name }} <span class="role">{{ $role }}</span>
            <form method="post" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </header>
@endauth

<main>
    @if (session('ok'))<div class="alert ok">{{ session('ok') }}</div>@endif
    @if (session('err'))<div class="alert err">{{ session('err') }}</div>@endif
    @if ($errors->any())
        <div class="alert err">
            <ul>
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>
</body>
</html>
