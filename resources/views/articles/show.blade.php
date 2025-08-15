@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Detail Article</h3>

        <table class="table table-bordered table-striped">
            <tr>
                <th width="25%">Title</th>
                <th width="10px">:</th>
                <td>{{ $article->title }}</td>
            </tr>
            <tr>
                <th width="25%">Slug</th>
                <th width="10px">:</th>
                <td>{{ $article->slug }}</td>
            </tr>
            <tr>
                <th width="25%">Content</th>
                <th width="10px">:</th>
                <td>{{ $article->content }}</td>
            </tr>
            <tr>
                <th width="25%">Author</th>
                <th width="10px">:</th>
                <td>{{ $article->author }}</td>
            </tr>

            <tr>
                <th width="25%">Category</th>
                <th width="10px">:</th>
                <td>{{ $article->category->name }}</td>
            </tr>
        </table>
            <div class="mt-3">
                <a href="{{ route('articles.index') }}" class="btn btn-primary">Back</a>
                <a href="{{ route('articles.edit', $article->id) }}" class="btn btn-warning">Update</a>
                <a href="javascript:;" onclick="handleDelete('{{ $article->id }}')" class="btn btn-danger">Delete</a>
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
            form.setAttribute('action', '{{ url("/articles") }}/' + id);
            form.submit();
        }
    </script>
@endpush
