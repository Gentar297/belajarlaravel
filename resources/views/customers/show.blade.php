@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Detail Customers</h3>

        <table class="table table-striped">
            <tr>
                <th width="25%">Name</th>
                <th width="10px">:</th>
                <td>{{ $customers->name }}</td>
            </tr>
            <tr>
                <th width="25%">Address</th>
                <th width="10px">:</th>
                <td>{{ $customers->address }}</td>
            </tr>
            <tr>
                <th width="25%">Province</th>
                <th width="10px">:</th>
                <td>{{ $customers->province }}</td>
            </tr>
            <tr>
                <th width="25%">City</th>
                <th width="10px">:</th>
                <td>{{ $customers->city }}</td>
            </tr>
            <tr>
                <th width="25%">Phone</th>
                <th width="10px">:</th>
                <td>{{ $customers->phone }}</td>
            </tr>
            <tr>
                <th width="25%">Email</th>
                <th width="10px">:</th>
                <td>{{ $customers->email }}</td>
            </tr>
            <tr>
                <th width="25%">Created</th>
                <th width="10px">:</th>
                <td>{{ $customers->created_at }}</td>
            </tr>

            <tr>
                <th width="25%">Updated</th>
                <th width="10px">:</th>
                <td>{{ $customers->updated_at }}</td>
            </tr>
        </table>
        <div class="mt-3">
            <a href="{{ route('customers.index') }}" class="btn btn-sm btn-primary">Back</a>
            <a href="{{ route('customers.edit', $customers->id) }}" class="btn btn-sm btn-warning">Update</a>
            <a href="javascript:;" onclick="handleDelete('{{ $customers->id }}')" class="btn btn-sm btn-danger">Delete</a>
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
                        form.setAttribute('action', '{{ url("/customers") }}/' + id);
                        form.submit();
                    }
                });
            }
    </script>
@endpush
