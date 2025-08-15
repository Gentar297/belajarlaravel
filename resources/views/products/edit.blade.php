@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Edit Products</h3>
        <a href="{{ route('products.index') }}" class="btn btn-primary my-3">Back</a>
        <div class="row">
            <div class="col-md-6">
                <div class="card card-body">
                    <form action="{{ route('products.update', $products->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group mb-3">
                                <label for="supplier_id" class="form-label">Supplier Id</label>
                                <select name="supplier_id" id="supplier_id" class="form-select">
                                    <option value="">Choose Supplier</option>
                                    @foreach ($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}" {{ $products->supplier_id == $supplier->id ? 'selected' : '' }}>{{ $supplier->name }}</option>
                                    @endforeach
                                </select>
                                @error('supplier_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="name">Name</label>
                            <input type="text" name="name" id="name" value="{{ $products->name }}" class="form-control" />
                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="images" class="form-label">Images</label>
                            <input type="file" name="images" id="images" value="{{ $products->images }}" class="form-control"  />
                            <img src="{{ asset('storage/images/'. $products->images) }}" width="80">
                            @error('images')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="stock">Stock</label>
                            <input type="number" name="stock" id="stock" min="0" step="1" placeholder="0" value="{{ $products->stock }}" class="form-control" />
                            @error('stock')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                                <label for="unit" class="form-label">Unit</label>
                                <select name="unit" id="unit" value="{{ $products->unit }}" class="form-select">
                                    <option value="">Choose Unit</option>
                                    @foreach ($suppliers as $supplier)
                                        <option value="pcs">Pcs</option>
                                        <option value="box">Box</option>
                                        <option value="kg">Kilogram (Kg)</option>
                                        <option value="g">Gram (g)</option>
                                        <option value="pack">Pack</option>
                                    @endforeach
                                </select>
                                @error('unit')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="price">Price</label>
                            <input type="number" name="price" id="price" step="0.01" min="0" placeholder="0.00" value="{{ $products->price }}" class="form-control" />
                            @error('price')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="discount">Discount</label>
                            <input type="number" name="discount" id="discount" step="0.01" min="0" max="100" placeholder="0.00" value="{{ $products->discount }}" class="form-control" />
                            @error('discount')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea name="description" id="description" rows="10" class="form-control">{{ $products->description }}</textarea>
                                @error('description')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <button type="reset" class="btn btn-secondary">Reset</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
