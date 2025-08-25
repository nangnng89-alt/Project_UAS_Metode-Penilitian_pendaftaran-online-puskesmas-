@extends('layouts.app')

@section('content')
<body style="background: url('{{ asset('images/hyu.png') }}') no-repeat center center fixed;
             background-size: cover;
             min-height: 100vh;">

    <div class="p-5 rounded text-white">
        <h1>Selamat Datang, {{ Auth::user()->name }}!</h1>
        <p>Anda berhasil login ke sistem pendaftaran pasien</p>
        
        {{-- Tombol menuju halaman pendaftaran --}}
        <a href="{{ route('pendaftaran.create') }}" class="btn btn-success btn-lg mt-3">
            PASIEN BARU
        </a>
        
        {{-- Tombol menuju halaman pendaftaran --}}
        <a href="{{ route('pendaftaran.index') }}" class="btn btn-success btn-lg mt-3">
            PASIEN LAMA
        </a>
    </div>
</div>
@endsection
