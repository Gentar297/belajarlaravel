<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('supplier')->orderBy('created_at', 'desc')->get();

        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers = Supplier::orderBy('name', 'asc')->get();
        return view('products.create', compact('suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required',
            'name' => 'required|min:2|max:255',
            'images' => 'mimes:jpg,jpeg,png|max:2048',
            'stock' => 'required',
            'unit' => 'required',
            'price' => 'required',
            'discount' => 'required',
            'description' => 'required',
        ], [
            'supplier_id.required' => 'Supplier Id harus diisi',
            'name.required' => 'Name harus diisi',
            'name.min' => 'Supplier Id minimal 2 karakter',
            'name.max' => 'Supplier Id maximal 255 karakter',
            'stock.required' => 'Stock harus diisi',
            'unit.required' => 'Unit harus diisi',
            'price.required' => 'Price harus diisi',
            'discount.required' => 'Discount harus diisi',
            'description.required' => 'Description harus diisi',
        ]);

        $images = $request->file('images');
        $directory = 'images/';
        $filename = Str::random(10) . '.' . $images->getClientOriginalExtension();
        Storage::putFileAs($directory, $images, $filename);

        $product = Product::create([
            'supplier_id' => $request->supplier_id,
            'name' => $request->name,
            'images' => $filename,
            'stock' => $request->stock,
            'unit' => $request->unit,
            'price' => $request->price,
            'discount' => $request->discount,
            'description' => $request->description,
        ]);

        return redirect()->route('products.index', $product->id);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $products = Product::find($id);
        return view('products.show', compact('products'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $products = Product::findOrFail($id);
        $suppliers = Supplier::orderBy('name', 'asc')->get();
        return view('products.edit', compact('products', 'suppliers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'supplier_id' => 'required',
            'name' => 'required|min:2|max:255',
            'images' => 'mimes:jpg,jpeg,png|max:2048',
            'stock' => 'required',
            'unit' => 'required',
            'price' => 'required',
            'discount' => 'required',
            'description' => 'required',
        ], [
            'supplier_id.required' => 'Supplier Id harus diisi',
            'name.required' => 'Name harus diisi',
            'name.min' => 'Supplier Id minimal 2 karakter',
            'name.max' => 'Supplier Id maximal 255 karakter',
            'stock.required' => 'Stock harus diisi',
            'unit.required' => 'Unit harus diisi',
            'price.required' => 'Price harus diisi',
            'discount.required' => 'Discount harus diisi',
            'description.required' => 'Description harus diisi',
        ]);

        $products = Product::find($id);
        $filename = $products->images;

        if ($request->hasFile('images')) {
            $images = $request->file('images');
            $directory = 'images/';
            $filename = Str::random(10) . '.' . $images->getClientOriginalExtension();
            Storage::putFileAs($directory, $images, $filename);
        }

        $products->update([
            'supplier_id' => $request->supplier_id,
            'name' => $request->name,
            'images' => $filename,
            'stock' => $request->stock,
            'unit' => $request->unit,
            'price' => $request->price,
            'discount' => $request->discount,
            'description' => $request->description,
        ]);

        return redirect()->route('products.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $products = Product::findOrFail($id);
        $products->delete();
        return redirect()->route('products.index');
    }
}
