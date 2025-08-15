@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Detail Category</h3>

        <table class="table table-bordered table-striped">
            <tr>
                <th width="25%">Name</th>
                <th width="10px">:</th>
                <td>{{ $category->name }}</td>
            </tr>
            <tr>
                <th width="25%">Slug</th>
                <th width="10px">:</th>
                <td>{{ $category->slug }}</td>
            </tr>
            <tr>
                <th width="25%">Description</th>
                <th width="10px">:</th>
                <td>{{ $category->description }}</td>
            </tr>
            <tr>
                <th width="25%">Dibuat Pada</th>
                <th width="10px">:</th>
                <td>{{ $category->created_at }}</td>
            </tr>

            <tr>
                <th width="25%">Diperbarui Pada</th>
                <th width="10px">:</th>
                <td>{{ $category->updated_at }}</td>
            </tr>
        </table>
            <div class="mt-3">
                <a href="{{ route('category.index') }}" class="btn btn-primary">Back</a>
                <a href="{{ route('category.edit', $category->id) }}" class="btn btn-warning">Update</a>
                <a href="javascript:;" onclick="handleDelete('{{ $category->id }}')" class="btn btn-danger">Delete</a>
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
            form.setAttribute('action', '{{ url("/category") }}/' + id);
            form.submit();
        }
    </script>
@endpush
