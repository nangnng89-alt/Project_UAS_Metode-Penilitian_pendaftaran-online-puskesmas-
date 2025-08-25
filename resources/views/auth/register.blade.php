@extends('layouts.app')

@section('content')
<body style="background: url('{{ asset('images/cvo.png') }}') no-repeat center center fixed;
             background-size: cover;
             min-height: 100vh;">

<div class="row justify-content-center text-white">
    <div class="col-md-5">
        <h3 class="mb-3">Register Akun</h3>

        {{-- Pesan sukses --}}
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- Pesan error validasi --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST">
            @csrf
            <div class="mb-2">
                <label>Nama</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>

            <div class="mb-2">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>

            <div class="mb-2">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-success">Daftar</button>
            <a href="{{ route('login') }}" class="btn btn-link">Sudah punya akun? Login</a>
        </form>
    </div>
</div>
@endsection
