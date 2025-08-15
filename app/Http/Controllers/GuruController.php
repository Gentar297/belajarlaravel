<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $guru = Guru::orderBy('created_at', 'desc')->get();
        return view('guru.index', compact('guru'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('guru.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate ([
        'nip' => 'required|unique:guru,nip|min:4|max:4',
        'nama' => 'required|min:1|max:255',
        'tempat_lahir' => 'required',
        'tanggal_lahir' => 'required',
        'jenis_kelamin' => 'required',
        'alamat' => 'required',
        'no_telp' => 'required',
        'email' => 'required',
        'foto' => 'required',
    ], [
        'nip.required' => 'NIP harus diisi',
        'nip.unique' => 'NIP sudah ada, silahkan ganti NIS',
        'nip.min' => 'NIP minimal 4 karakter',
        'nip.max' => 'NIP maksimal 4 karakter',
        'nama.required' => 'Nama harus diisi',
        'nama.min' => 'Nama minimal 1 karakter',
        'nama.max' => 'Nama maksimal 255 karakter',
        'tempat_lahir.required' => 'Tempat Lahir harus diisi',
        'tanggal_lahir.required' => 'Tanggal Lahir harus diisi',
        'jenis_kelamin.required' => 'Jenis Kelamin Halaman harus diisi',
        'alamat.required' => 'Alamat harus diisi',
        'no_telp.required' => 'Nomor Telepon harus diisi',
        'email.required' => 'Email harus diisi',
        'foto.required' => 'Foto harus diisi',
    ]);

        Guru::create($request->all());
        return redirect()->route('guru.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $guru = Guru::find($id);
        return view('guru.show', compact('guru'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $guru = Guru::find($id);
        return view('guru.edit', compact('guru'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate ([
        'nip' => 'required|min:4|max:4',
        'nama' => 'required|min:1|max:255',
        'tempat_lahir' => 'required',
        'tanggal_lahir' => 'required',
        'jenis_kelamin' => 'required',
        'alamat' => 'required',
        'no_telp' => 'required',
        'email' => 'required',
        'foto' => 'required',
    ], [
        'nip.required' => 'NIP harus diisi',
        'nip.min' => 'NIP minimal 4 karakter',
        'nip.max' => 'NIP maksimal 4 karakter',
        'nama.required' => 'Nama harus diisi',
        'nama.min' => 'Nama minimal 1 karakter',
        'nama.max' => 'Nama maksimal 255 karakter',
        'tempat_lahir.required' => 'Tempat Lahir harus diisi',
        'tanggal_lahir.required' => 'Tanggal Lahir harus diisi',
        'jenis_kelamin.required' => 'Jenis Kelamin Halaman harus diisi',
        'alamat.required' => 'Alamat harus diisi',
        'no_telp.required' => 'Nomor Telepon harus diisi',
        'email.required' => 'Email harus diisi',
        'foto.required' => 'Foto harus diisi',
    ]);
        $guru = Guru::find($id);
        $guru->update($request->all());
        return redirect()->route('guru.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
    $guru = Guru::findOrFail($id);
    $guru->delete();

    return redirect()->route('guru.index');
    }
}
