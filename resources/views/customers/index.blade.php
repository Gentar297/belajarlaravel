@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Data Customer</h3>
        <a href="{{ route('customers.create') }}" class="btn btn-primary my-3">Add New Customers</a>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>Address</th>
                    <th>Province</th>
                    <th>City</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @if ($customers->isEmpty())
                    <tr>
                        <td colspan="8" class="text-center">Customers Is Empty</td>
                    </tr>
                @endif
                @foreach ($customers as $customer)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $customer->name }}</td>
                        <td>{{ $customer->address }}</td>
                        <td>{{ $customer->province }}</td>
                        <td>{{ $customer->city }}</td>
                        <td>{{ $customer->phone }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>
                            <a href="{{ route('customers.show', $customer->id) }}" class="btn btn-sm btn-primary">Show</a>
                            <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-sm btn-warning">Update</a>
                            <a href="javascript:;" onclick="handleDelete('{{ $customer->id }}')" class="btn btn-sm btn-danger">Delete</a>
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
                        form.setAttribute('action', '{{ url("/customers") }}/' + id);
                        form.submit();
                    }
                });
            }
    </script>
@endpush
