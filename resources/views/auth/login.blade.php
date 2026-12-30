@extends('layouts::index')

@section('title', 'Login | Andreas Sitepu')

@section('content')
<div class="container admin-wrap" style="max-width: 500px;">
    <h2 class="mb-4">Login</h2>

    <form action="{{ route('login') }}" method="POST" class="panel p-4">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" name="email" id="email" autocomplete="username" autofocus
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" autocomplete="current-password"
                   class="form-control @error('password') is-invalid @enderror">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label" for="remember">Ingat saya</label>
        </div>

        <button type="submit" class="btn btn-cobalt w-100">Login</button>
    </form>
</div>
@endsection
