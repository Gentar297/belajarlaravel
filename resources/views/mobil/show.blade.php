@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Detail Mobil</h3>

        <table class="table table-bordered table-striped">
            <tr>
                <th width="25%">Merek</th>
                <th width="10px">:</th>
                <td>{{ $mobil->merek }}</td>
            </tr>
            <tr>
                <th width="25%">Tipe</th>
                <th width="10px">:</th>
                <td>{{ $mobil->tipe }}</td>
            </tr>
            <tr>
                <th width="25%">Warna</th>
                <th width="10px">:</th>
                <td>{{ $mobil->warna }}</td>
            </tr>
            <tr>
                <th width="25%">Jumlah Roda</th>
                <th width="10px">:</th>
                <td>{{ $mobil->jumlah_roda }}</td>
            </tr>
            <tr>
                <th width="25%">Nomor Mesin</th>
                <th width="10px">:</th>
                <td>{{ $mobil->nomor_mesin }}</td>
            </tr>
            <tr>
                <th width="25%">Gambar</th>
                <th width="10px">:</th>
                <td>{{ $mobil->gambar }}</td>
            </tr>
            <tr>
                <th width="25%">Dibuat Pada</th>
                <th width="10px">:</th>
                <td>{{ $mobil->created_at }}</td>
            </tr>

            <tr>
                <th width="25%">Diperbarui Pada</th>
                <th width="10px">:</th>
                <td>{{ $mobil->updated_at }}</td>
            </tr>
        </table>
            <div class="mt-3">
                <a href="{{ route('mobil.index') }}" class="btn btn-primary">Kembali</a>
                <a href="{{ route('mobil.edit', $mobil->id) }}" class="btn btn-warning">Edit</a>
                <a href="javascript:;" onclick="handleDelete('{{ $mobil->id }}')" class="btn btn-danger">Hapus</a>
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
            form.setAttribute('action', '{{ url("/mobil") }}' + id);
            form.submit();
        }
    </script>
@endpush
