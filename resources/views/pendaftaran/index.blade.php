@extends('layouts.app')

@section('content')
<body style="background: url('{{ asset('images/dari.png') }}') no-repeat center center fixed;
             background-size: cover;
             min-height: 100vh;">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Daftar Pasien</h2>
    <div>
        <a href="{{ route('home') }}" class="btn btn-primary">Kembali</a>
        <a href="{{ route('pendaftaran.create') }}" class="btn btn-success">Tambah Pendaftar</a>
    </div>
</div>

{{-- Pesan sukses --}}
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

{{-- Cek apakah ada data --}}
@if($pendaftaran->count() > 0)
    <div >
    <table class="table table-bordered table-striped " style='text-align: center;'>
        <thead class="table-light">
            <tr>
                <th>Nomor Antrian</th>
                <th>Nama</th>
                <th>Email</th>
                <th>No HP</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pendaftaran as $p)
                <tr>
                    <td>{{ $p->nomor_antrian }}</td>
                    <td>{{ $p->nama }}</td>
                    <td>{{ $p->email }}</td>
                    <td>{{ $p->no_hp }}</td>
                    <td>{{ $p->alamat }}</td>
                    <td>
                       
                        <form action="{{ route('pendaftaran.destroy', $p->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@else
    <div class="alert alert-info">Belum ada data pendaftar.</div>
@endif
@endsection
