@extends('layouts.app')

@section('content')
<body style="background: url('{{ asset('images/mki.png') }}') no-repeat center center fixed;
             background-size: cover;
             min-height: 100vh;">

<div class="row justify-content-center p-5 rounded text-white">
    <div class="col-md-4">
        <h3 class="mb-3">Login</h3>
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-2">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-2">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Login</button>
        </form>
        <a href="{{ route('register') }}" class="btn btn-link">Belum punya akun? Daftar</a>
    </div>
</div>
@endsection
