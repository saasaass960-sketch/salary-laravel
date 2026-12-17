@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="card login">
    <h2>Sign in</h2>
    <form method="post" action="{{ route('login.submit') }}" autocomplete="on">
        @csrf
        <label>Username
            <input name="username" value="{{ old('username') }}" required autofocus>
        </label>
        <label>Password
            <input type="password" name="password" required>
        </label>
        <button class="btn" type="submit">Login</button>
    </form>
</div>
@endsection
