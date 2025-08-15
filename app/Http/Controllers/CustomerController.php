<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customers = Customer::orderBy('name', 'asc')->get();
        return view('customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:2|max:255',
            'address' => 'required|min:2|max:255',
            'province' => 'required|min:2|max:100',
            'city' => 'required|min:2|max:255',
            'phone' => 'required|min:2|max:255',
            'email' => 'required|unique:customers,email|min:2|max:255',
        ],[
            'name.required' => 'Name harus diisi',
            'name.min' => 'Name minimal 2',
            'name.max' => 'Name maximal 255',
            'address.required' => 'Address harus diisi',
            'address.min' => 'Address minimal 2',
            'address.max' => 'Address maximal 255',
            'province.required' => 'Province harus diisi',
            'province.min' => 'Province minimal 2',
            'province.max' => 'Province maximal 100',
            'city.required' => 'City harus diisi',
            'city.min' => 'City minimal 2',
            'city.max' => 'City maximal 100',
            'phone.required' => 'Name harus diisi',
            'phone.min' => 'Phone minimal 2',
            'phone.max' => 'Phone maximal 100',
            'email.required' => 'Email harus diisi',
            'email.unique' => 'Email sudah ada, dimohon ganti email',
            'email.min' => 'Email minimal 2',
            'email.max' => 'Email maximal 255',
        ]);

        $customers = Customer::create($request->all());
        return redirect()->route('customers.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $customers = Customer::find($id);
        return view('customers.show', compact('customers'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $customers = Customer::find($id);
        return view('customers.edit', compact('customers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|min:2|max:255',
            'address' => 'required|min:2|max:255',
            'province' => 'required|min:2|max:100',
            'city' => 'required|min:2|max:255',
            'phone' => 'required|min:2|max:255',
            'email' => 'required|unique:customers,email|min:2|max:255',
        ],[
            'name.required' => 'Name harus diisi',
            'name.min' => 'Name minimal 2',
            'name.max' => 'Name maximal 255',
            'address.required' => 'Address harus diisi',
            'address.min' => 'Address minimal 2',
            'address.max' => 'Address maximal 255',
            'province.required' => 'Province harus diisi',
            'province.min' => 'Province minimal 2',
            'province.max' => 'Province maximal 100',
            'city.required' => 'City harus diisi',
            'city.min' => 'City minimal 2',
            'city.max' => 'City maximal 100',
            'phone.required' => 'Name harus diisi',
            'phone.min' => 'Phone minimal 2',
            'phone.max' => 'Phone maximal 100',
            'email.required' => 'Email harus diisi',
            'email.unique' => 'Email sudah ada, dimohon ganti email',
            'email.min' => 'Email minimal 2',
            'email.max' => 'Email maximal 255',
        ]);

        $customers = Customer::find($id);
        $customers->update($request->all());
        return redirect()->route('customers.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $customers = Customer::find($id);
        $customers->delete();
        return redirect()->route('customers.index');
    }
}
