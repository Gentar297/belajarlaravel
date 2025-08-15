@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Detail Suppliers</h3>

        <table class="table table-striped">
            <img src="{{ asset('storage/images/'. $products->images) }}" width="80">
            <tr>
                <th width="25%">Suppliers</th>
                <th width="10px">:</th>
                <td>{{ $products->supplier->name ?? '-' }}</td>
            </tr>
            <tr>
                <th width="25%">Name</th>
                <th width="10px">:</th>
                <td>{{ $products->name }}</td>
            </tr>
            <tr>
                <th width="25%">Images</th>
                <th width="10px">:</th>
                <td>{{ $products->images }}</td>
            </tr>
            <tr>
                <th width="25%">Stock</th>
                <th width="10px">:</th>
                <td>{{ $products->stock }}</td>
            </tr>
            <tr>
                <th width="25%">Unit</th>
                <th width="10px">:</th>
                <td>{{ $products->unit }}</td>
            </tr>
            <tr>
                <th width="25%">Price</th>
                <th width="10px">:</th>
                <td>{{ $products->price }}</td>
            </tr>
            <tr>
                <th width="25%">Discount</th>
                <th width="10px">:</th>
                <td>{{ $products->discount }}</td>
            </tr>
            <tr>
                <th width="25%">Description</th>
                <th width="10px">:</th>
                <td>{{ $products->description }}</td>
            </tr>
        </table>
        <div class="mt-3">
                <a href="{{ route('products.index') }}" class="btn btn-primary">Kembali</a>
                <a href="{{ route('products.edit', $products->id) }}" class="btn btn-warning">Edit</a>
                <a href="javascript:;" onclick="handleDelete('{{ $products->id }}')" class="btn btn-danger">Hapus</a>
        </div>
    </div>
<form action="" id="form-delete" method="POST">
        @csrf
        @method('DELETE')
    </form>
@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript">
        function handleDelete(id) {
            Swal.fire({
                    title: "Apakah kamu yakin?",
                    text: "Data yang dihapus tidak bisa dikembalikan.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#dc3545",
                    cancelButtonColor: "#adb5bd",
                    confirmButtonText: "Yes, Hapus!",
                    cancelButtonText: "Batal"
                }).then((result) => {
                    if (result.isConfirmed) {
                        var form = document.getElementById('form-delete');
                        form.setAttribute('action', '{{ url("/products") }}/' + id);
                        form.submit();
                    }
                });
            }
    </script>
@endpush
