@extends('layouts.app')

@section('content')
<h2>Edit Pendaftar</h2>

<form action="{{ route('pendaftaran.update', $pendaftaran->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" value="{{ $pendaftaran->nama }}" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ $pendaftaran->email }}" required>
    </div>
    <div class="mb-3">
        <label>No HP</label>
        <input type="text" name="no_hp" class="form-control" value="{{ $pendaftaran->no_hp }}" required>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('pendaftaran.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
