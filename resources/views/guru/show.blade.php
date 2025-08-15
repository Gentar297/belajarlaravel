@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Detail Guru</h3>

        <table class="table table-bordered table-striped">
            <tr>
                <th width="25%">NIP</th>
                <th width="10px">:</th>
                <td>{{ $guru->nip }}</td>
            </tr>
            <tr>
                <th width="25%">Nama</th>
                <th width="10px">:</th>
                <td>{{ $guru->nama }}</td>
            </tr>
            <tr>
                <th width="25%">Tempat Lahir</th>
                <th width="10px">:</th>
                <td>{{ $guru->tempat_lahir }}</td>
            </tr>
            <tr>
                <th width="25%">Tanggal Lahir</th>
                <th width="10px">:</th>
                <td>{{ $guru->tanggal_lahir }}</td>
            </tr>
            <tr>
                <th width="25%">Jenis Kelamin</th>
                <th width="10px">:</th>
                <td>{{ $guru->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
            </tr>
            <tr>
                <th width="25%">Alamat</th>
                <th width="10px">:</th>
                <td>{{ $guru->alamat }}</td>
            </tr>
            <tr>
                <th width="25%">Nomor Telepon</th>
                <th width="10px">:</th>
                <td>{{ $guru->no_telp }}</td>
            </tr>
            <tr>
                <th width="25%">Email</th>
                <th width="10px">:</th>
                <td>{{ $guru->email }}</td>
            </tr>
            <tr>
                <th width="25%">Foto</th>
                <th width="10px">:</th>
                <td>{{ $guru->foto }}</td>
            </tr>
            <tr>
                <th width="25%">Dibuat Pada</th>
                <th width="10px">:</th>
                <td>{{ $guru->created_at }}</td>
            </tr>

            <tr>
                <th width="25%">Diperbarui Pada</th>
                <th width="10px">:</th>
                <td>{{ $guru->updated_at }}</td>
            </tr>
        </table>
            <div class="mt-3">
                <a href="{{ route('guru.index') }}" class="btn btn-primary">Kembali</a>
                <a href="{{ route('guru.edit', $guru->id) }}" class="btn btn-warning">Edit</a>
                <a href="javascript:;" onclick="handleDelete('{{ $guru->id }}')" class="btn btn-danger">Hapus</a>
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
            form.setAttribute('action', '{{ url("/guru") }}/' + id);
            form.submit();
        }
    </script>
@endpush
