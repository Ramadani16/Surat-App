<?php

namespace App\Http\Controllers;

use App\Models\BiodataPegawai;
use App\Models\User;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Inertia\Inertia;
use App\Mail\SendPasswordToUser;

class BiodataPegawaiController extends Controller
{
    public function index()
    {
        $pegawai = BiodataPegawai::with('ruangan')->get();
        $ruangans = Ruangan::all();
        return Inertia::render('BiodataPegawai', [
            'pegawai' => $pegawai,
            'ruangans' => $ruangans,
            'flash' => session('success') ? ['success' => session('success')] : null,
            'errors' => session('errors') ? session('errors')->getBag('default')->getMessages() : (object)[],
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'nip' => 'required|string|max:30|unique:biodata_pegawai,nip',
            'jabatan' => 'required|string|max:100',
            'email' => 'required|email|unique:biodata_pegawai,email|unique:users,email',
            'noHP' => 'required|string|max:20',
            'ruangan_id' => 'required|exists:ruangan,id',
        ]);

        $pegawai = BiodataPegawai::create([
            'nama' => $request->nama,
            'nip' => $request->nip,
            'jabatan' => $request->jabatan,
            'email' => $request->email,
            'noHP' => $request->noHP,
            'ruangan_id' => $request->ruangan_id,
        ]);

        $randomPassword = Str::random(8);
        
        User::create([
            'name' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($randomPassword),
            'role' => 'pegawai_kpu',
        ]);

        Mail::to($request->email)->send(new SendPasswordToUser($request->nama, $randomPassword, $request->email));

        return redirect()->route('biodata.index')->with('success', 'Data pegawai & akun berhasil dibuat. Password telah dikirim ke email.');
    }

    public function update(Request $request, $id)
{
    $pegawai = BiodataPegawai::findOrFail($id);

    // Cari user lama berdasarkan email sebelum update
    $user = User::where('email', $pegawai->getOriginal('email'))->first();

    $request->validate([
        'nama' => 'required|string|max:100',
        'nip' => 'required|string|max:30|unique:biodata_pegawai,nip,'.$id.',pegawaiId',
        'jabatan' => 'required|string|max:100',
        'email' => [
            'required',
            'email',
            'unique:biodata_pegawai,email,'.$id.',pegawaiId',
            $user ? 'unique:users,email,'.$user->id : 'unique:users,email'
        ],
        'noHP' => 'required|string|max:20',
        'ruangan_id' => 'required|exists:ruangan,id',
    ]);

    // Update pegawai
    $pegawai->update([
        'nama' => $request->nama,
        'nip' => $request->nip,
        'jabatan' => $request->jabatan,
        'email' => $request->email,
        'noHP' => $request->noHP,
        'ruangan_id' => $request->ruangan_id,
    ]);

    // Update user jika ada
    if ($user) {
        $user->update([
            'name' => $request->nama,
            'email' => $request->email,
        ]);
    }

    return redirect()->route('biodata.index')->with('success', 'Data pegawai berhasil diperbarui');
}


    public function destroy($id)
    {
        $pegawai = BiodataPegawai::findOrFail($id);
        
        // Hapus user terkait
        $user = User::where('email', $pegawai->email)->first();
        if ($user) {
            $user->delete();
        }
        
        $pegawai->delete();

        return redirect()->route('biodata.index')->with('success', 'Data pegawai berhasil dihapus');
    }
}