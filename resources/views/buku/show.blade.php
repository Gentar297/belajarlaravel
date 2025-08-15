@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Detail Buku</h3>

        <table class="table table-bordered table-striped">
            <tr>
                <th width="25%">Judul</th>
                <th width="10px">:</th>
                <td>{{ $buku->judul }}</td>
            </tr>
            <tr>
                <th width="25%">Penulis</th>
                <th width="10px">:</th>
                <td>{{ $buku->penulis }}</td>
            </tr>
            <tr>
                <th width="25%">Cover</th>
                <th width="10px">:</th>
                <td>{{ $buku->cover }}</td>
            </tr>
            <tr>
                <th width="25%">Jumlah Halaman</th>
                <th width="10px">:</th>
                <td>{{ $buku->jumlah_halaman }}</td>
            </tr>
            <tr>
                <th width="25%">Penerbit</th>
                <th width="10px">:</th>
                <td>{{ $buku->penerbit }}</td>
            </tr>
            <tr>
                <th width="25%">Tahun Terbit</th>
                <th width="10px">:</th>
                <td>{{ $buku->tahun_terbit }}</td>
            </tr>
            <tr>
                <th width="25%">Sinopsis</th>
                <th width="10px">:</th>
                <td>{{ $buku->sinopsis }}</td>
            </tr>
            <tr>
                <th width="25%">Guru</th>
                <th width="10px">:</th>
                <td>{{ $item->guru->nama }}</td>
            </tr>
            <tr>
                <th width="25%">Dibuat Pada</th>
                <th width="10px">:</th>
                <td>{{ $buku->created_at }}</td>
            </tr>

            <tr>
                <th width="25%">Diperbarui Pada</th>
                <th width="10px">:</th>
                <td>{{ $buku->updated_at }}</td>
            </tr>
        </table>
            <div class="mt-3">
                <a href="{{ route('buku.index') }}" class="btn btn-primary">Kembali</a>
                <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-warning">Edit</a>
                <a href="javascript:;" onclick="handleDelete('{{ $buku->id }}')" class="btn btn-danger">Hapus</a>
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
            form.setAttribute('action', '{{ url("/buku") }}/' + id);
            form.submit();
        }
    </script>
@endpush
