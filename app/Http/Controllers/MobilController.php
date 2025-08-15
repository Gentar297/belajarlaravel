<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Mobil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MobilController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mobil = Mobil::all();
        return view('mobil.index', compact('mobil'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mobil.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate ([
        'merek' => 'required|min:2|max:255',
        'tipe' => 'required|min:2|max:255',
        'warna' => 'required',
        'jumlah_roda' => 'required',
        'nomor_mesin' => 'required',
        'gambar' => 'required|mimes:png,jpg,jpeg|max:2048',
    ], [
        'merek.required' => 'Merek harus diisi',
        'merek.min' => 'Merek minimal 2 karakter',
        'merek.max' => 'Merek maksimal 255 karakter',
        'tipe.required' => 'Tipe harus diisi',
        'nama.min' => 'Tipe minimal 2 karakter',
        'nama.max' => 'Tipe maksimal 255 karakter',
        'warna.required' => 'Warna harus diisi',
        'jumlah_roda.required' => 'Jumlah Roda harus diisi',
    ]);

        $gambar = $request->file('gambar');
        $filename = date('Y-m-d').$gambar->getClientOriginalName();
        $path = 'gambar-mobil/'.$filename;

        Storage::disk('public')->put($path, file_get_contents($gambar));

        $data['merek'] = $request->merek;
        $data['tipe'] = $request->tipe;
        $data['warna'] = $request->warna;
        $data['jumlah_roda'] = $request->jumlah_roda;
        $data['nomor_mesin'] = $request->nomor_mesin;
        $data['gambar'] = $filename;

        $mobil = Mobil::create($data);
        return redirect()->route('mobil.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $mobil = Mobil::find($id);
        return view('mobil.show', compact('mobil'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
    $mobil = Mobil::find($id);
        return view('mobil.edit', compact('mobil'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate ([
        'merek' => 'required|min:2|max:255',
        'tipe' => 'required|min:2|max:255',
        'warna' => 'required',
        'jumlah_roda' => 'required',
        'nomor_mesin' => 'required',
        'gambar' => 'required',
    ], [
        'merek.required' => 'Merek harus diisi',
        'merek.min' => 'Merek minimal 2 karakter',
        'merek.max' => 'Merek maksimal 255 karakter',
        'tipe.required' => 'Tipe harus diisi',
        'nama.min' => 'Tipe minimal 2 karakter',
        'nama.max' => 'Tipe maksimal 255 karakter',
        'warna.required' => 'Warna harus diisi',
        'jumlah_roda.required' => 'Jumlah Roda harus diisi',
        'gambar.required' => 'Gambar harus diisi',
    ]);
        $mobil = Mobil::find($id);
        $mobil->update($request->all());
        return redirect()->route('mobil.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
    $mobil = Mobil::findOrFail($id);
    $mobil->delete();

    return redirect()->route('mobil.index');
    }
}
