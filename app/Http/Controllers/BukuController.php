<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Guru;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    $buku = DB::table('buku')
        ->leftJoin('guru', 'buku.penulis', '=', 'guru.nama') // atau kolom lain yang cocok
        ->select('buku.*', 'guru.nama as nama_guru')
        ->get();

    return view('buku.index', compact('buku'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $guru = Guru::all();
        return view('buku.create', compact('guru'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate ([
        'judul' => 'required|min:2|max:255',
        'penulis' => 'required',
        'cover' => 'required',
        'jumlah_halaman' => 'required|integer|min:1',
        'penerbit' => 'required',
        'tahun_terbit' => 'required',
        'sinopsis' => 'required',
    ], [
        'judul.required' => 'Judul harus diisi',
        'judul.min' => 'Judul minimal 2 karakter',
        'judul.max' => 'Judul maksimal 255 karakter',
        'penulis.required' => 'Penulis harus diisi',
        'cover.required' => 'Cover harus diisi',
        'jumlah_halaman.required' => 'Jumlah Halaman harus diisi',
        'jumlah_halaman.min' => 'Jumlah Halaman minimal 1',
        'penerbit.required' => 'Penerbit harus diisi',
        'tahun_terbit.required' => 'Tahun Terbit harus diisi',
        'sinopsis.required' => 'Sinopsis harus diisi',
    ]);

        Buku::create($request->all());
        return redirect()->route('buku.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $buku = Buku::find($id);
        return view('buku.show', compact('buku'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        $guru = Guru::orderBy('nama', 'asc')->get();
        return view('buku.edit', compact('buku', 'guru'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate ([
        'judul' => 'required|min:2|max:255',
        'penulis' => 'required',
        'cover' => 'required',
        'jumlah_halaman' => 'required|integer|min:1',
        'penerbit' => 'required',
        'tahun_terbit' => 'required',
        'sinopsis' => 'required',
    ], [
        'judul.required' => 'Judul harus diisi',
        'judul.min' => 'Judul minimal 2 karakter',
        'judul.max' => 'Judul maksimal 255 karakter',
        'penulis.required' => 'Penulis harus diisi',
        'cover.required' => 'Cover harus diisi',
        'jumlah_halaman.required' => 'Jumlah Halaman harus diisi',
        'jumlah_halaman.min' => 'Jumlah Halaman minimal 1',
        'penerbit.required' => 'Penerbit harus diisi',
        'tahun_terbit.required' => 'Tahun Terbit harus diisi',
        'sinopsis.required' => 'Sinopsis harus diisi',
    ]);
        $buku = Buku::find($id);
        $buku->update($request->all());
        return redirect()->route('buku.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
    $buku = Buku::findOrFail($id);
    $buku->delete();

    return redirect()->route('buku.index');
    }
}
