<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $suppliers = Supplier::orderBy('name', 'asc')->get();
        return view('suppliers.index', compact('suppliers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('suppliers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:2|max:255',
            'address' => 'required',
            'province' => 'required',
            'city' => 'required',
            'postcode' => 'required',
            'phone' => 'required',
            'fax' => 'required',
        ],[
            'name.required' => 'Name harus diisi',
            'name.min' => 'Name minimal 2 karakter',
            'name.max' => 'Name maximal 255 karakter',
            'address.required'=> 'Address harus diisi',
            'province.required' => 'Province harus diisi',
            'city.required' => 'City harus diisi',
            'postcode.required' => 'Postcode harus diisi',
            'phone.required' => 'Phone harus diisi',
            'fax' => 'Fax harus diisi',
        ]);

        $suppliers = Supplier::create($request->all());
        return redirect()->route('suppliers.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $suppliers = Supplier::find($id);
        return view('suppliers.show', compact('suppliers'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $suppliers = Supplier::find($id);
        return view('suppliers.edit', compact('suppliers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|min:2|max:255',
            'address' => 'required',
            'province' => 'required',
            'city' => 'required',
            'postcode' => 'required',
            'phone' => 'required',
            'fax' => 'required',
        ],[
            'name.required' => 'Name harus diisi',
            'name.min' => 'Name minimal 2 karakter',
            'name.max' => 'Name maximal 255 karakter',
            'address.required'=> 'Address harus diisi',
            'province.required' => 'Province harus diisi',
            'city.required' => 'City harus diisi',
            'postcode.required' => 'Postcode harus diisi',
            'phone.required' => 'Phone harus diisi',
            'fax' => 'Fax harus diisi',
        ]);

        $suppliers = Supplier::find($id);
        $suppliers->update($request->all());
        return redirect()->route('suppliers.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $suppliers = Supplier::findOrFail($id);
        $suppliers->delete();
        return redirect()->route('suppliers.index');
    }
}
