@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Detail Suppliers</h3>

        <table class="table table-striped">
            <tr>
                <th width="25%">Name</th>
                <th width="10px">:</th>
                <td>{{ $suppliers->name }}</td>
            </tr>
            <tr>
                <th width="25%">Address</th>
                <th width="10px">:</th>
                <td>{{ $suppliers->address }}</td>
            </tr>
            <tr>
                <th width="25%">Province</th>
                <th width="10px">:</th>
                <td>{{ $suppliers->province }}</td>
            </tr>
            <tr>
                <th width="25%">City</th>
                <th width="10px">:</th>
                <td>{{ $suppliers->city }}</td>
            </tr>
            <tr>
                <th width="25%">Postcode</th>
                <th width="10px">:</th>
                <td>{{ $suppliers->postcode }}</td>
            </tr>
            <tr>
                <th width="25%">Phone</th>
                <th width="10px">:</th>
                <td>{{ $suppliers->phone }}</td>
            </tr>
            <tr>
                <th width="25%">Fax</th>
                <th width="10px">:</th>
                <td>{{ $suppliers->fax }}</td>
            </tr>
            <tr>
                <th width="25%">Created</th>
                <th width="10px">:</th>
                <td>{{ $suppliers->created_at }}</td>
            </tr>

            <tr>
                <th width="25%">Updated</th>
                <th width="10px">:</th>
                <td>{{ $suppliers->updated_at }}</td>
            </tr>
        </table>
        <div class="mt-3">
            <a href="{{ route('suppliers.index') }}" class="btn btn-primary">Back</a>
            <a href="{{ route('suppliers.edit', $suppliers->id) }}" class="btn btn-warning">Update</a>
            <a href="javascript:;" onclick="handleDelete('{{ $suppliers->id }}')" class="btn btn-danger">Delete</a>
        </div>
    </div>
<form action="" id="form-delete" method="POST">
        @csrf
        @method('DELETE')
    </form>
@endsection
@push('scripts')
    <script type="text/javascript">
        function handleDelete(id) {
            var form = document.getElementById('form-delete');
            form.setAttribute('action', '{{ url("/suppliers") }}/' + id);
            form.submit();
        }
    </script>
@endpush
