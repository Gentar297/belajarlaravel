@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Data Products</h3>
        <a href="{{ route('products.create') }}" class="btn btn-primary my-3">
            Tambahkan Data Products
        </a>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Supplier Id</th>
                    <th>Name</th>
                    <th>Images</th>
                    <th>Stock</th>
                    <th>Unit</th>
                    <th>Price</th>
                    <th>Discount</th>
                    <th>Description</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @if ($products->isEmpty())
                    <tr>
                        <td colspan="10" class="text-center">
                            Products is Empty
                        </td>
                    </tr>
                @endif
                @foreach ($products as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->supplier->name }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->images }}</td>
                        <td>{{ $item->stock }}</td>
                        <td>{{ $item->unit }}</td>
                        <td>{{ $item->price }}</td>
                        <td>{{ $item->discount }}</td>
                        <td>{{ $item->description }}</td>
                        <td>
                            <a href="{{ route('products.show', $item->id) }}" class="btn btn-primary">Show</a>
                            <a href="{{ route('products.edit', $item->id) }}" class="btn btn-warning">Edit</a>
                            <a href="javascript:;" onclick="handleDelete('{{ $item->id }}')" class="btn btn-danger">Delete</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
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
