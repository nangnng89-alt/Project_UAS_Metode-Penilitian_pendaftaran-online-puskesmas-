<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    // Tampilkan semua pendaftar
    public function index()
    {
        $pendaftaran = Pendaftaran::latest()->get();
        return view('pendaftaran.index', compact('pendaftaran'));
    }

    // Form tambah
    public function create()
    {
        return view('pendaftaran.create');
    }

    // Simpan data
    public function store(Request $request){
    $request->validate([
        'nama'=>'required|string|max:100',
        'email'=>'required|email|unique:pendaftarans,email',
        'no_hp'=>'required|string|max:15',
        'alamat'=>'required|string|max:255',
    ]);

    // Ambil nomor antrian terakhir
    $last = \App\Models\Pendaftaran::orderBy('nomor_antrian', 'desc')->first();

    // Jika belum ada antrian, mulai dari 1
    $nextNumber = $last ? intval($last->nomor_antrian) + 1 : 1;

    // Format jadi 3 digit, misal 001, 002
    $formattedNumber = str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

    // Simpan data pendaftaran baru
    $pendaftaran = \App\Models\Pendaftaran::create([
        'nama'          => $request->nama,
        'email'         => $request->email,
        'no_hp'         => $request->no_hp,
        'alamat'        => $request->alamat,
        'nomor_antrian' => $formattedNumber,
    ]);

    return redirect()->route('pendaftaran.index')
        ->with('success', 'Pendaftaran berhasil! Nomor antrian Anda: ' . $formattedNumber);

    }
    
    // Form edit
    public function edit($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        return view('pendaftaran.edit', compact('pendaftaran'));
    }

    // Update data
    public function update(Request $request, $id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:pendaftarans,email,' . $pendaftaran->id,
            'no_hp' => 'required|string|max:15',
        ]);

        $pendaftaran->update($request->all());

        return redirect()->route('pendaftaran.index')
                         ->with('success', 'Data pendaftar berhasil diperbarui!');
    }

    // Hapus data
    public function destroy($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        $pendaftaran->delete();

        return redirect()->route('pendaftaran.index')
                         ->with('success', 'Data pendaftar berhasil dihapus!');
    }

    public function __construct()
    {

    $this->middleware('auth');

    }

}
