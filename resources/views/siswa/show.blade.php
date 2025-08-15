@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Detail Siswa</h3>

        <table class="table table-bordered table-striped">
            <tr>
                <th width="25%">NIS</th>
                <th width="10px">:</th>
                <td>{{ $siswa->nis }}</td>
            </tr>
            <tr>
                <th width="25%">Nama Siswa</th>
                <th width="10px">:</th>
                <td>{{ $siswa->nama }}</td>
            </tr>
            
            <tr>
                <th width="25%">Jenis Kelamin</th>
                <th width="10px">:</th>
                <td>{{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
            </tr>

            <tr>
                <th width="25%">Tempat, Tanggal Lahir</th>
                <th width="10px">:</th>
                <td>{{ $siswa->tempat_lahir }}, {{ Carbon\Carbon::parse($siswa->tanggal_lahir)->isoFormat('DD MMMM Y')}}</td>
            </tr>

            <tr>
                <th width="25%">Alamat</th>
                <th width="10px">:</th>
                <td>{{ $siswa->alamat }}</td>
            </tr>

            <tr>
                <th width="25%">Nomor Telepon</th>
                <th width="10px">:</th>
                <td>{{ $siswa->no_telp }}</td>
            </tr>

            <tr>
                <th width="25%">Dibuat Pada</th>
                <th width="10px">:</th>
                <td>{{ $siswa->created_at }}</td>
            </tr>

            <tr>
                <th width="25%">Diperbarui Pada</th>
                <th width="10px">:</th>
                <td>{{ $siswa->updated_at }}</td>
            </tr>
        </table>
            <div class="mt-3">
                <a href="{{ route('siswa.index') }}" class="btn btn-primary">Kembali</a>
                <a href="{{ route('siswa.edit', $siswa->id) }}" class="btn btn-warning">Edit</a>
                <a href="javascript:;" onclick="handleDelete('{{ $siswa->id }}')" class="btn btn-danger">Hapus</a>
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
            form.setAttribute('action', '{{ url("/siswa") }}/' + id);
            form.submit();
        }
    </script>
@endpush