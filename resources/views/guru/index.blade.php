@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Guru</h3>

        <a href="{{ route('guru.create') }}" class="btn btn-primary my-3">
            Tambahkan Baru
        </a>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Tempat Lahir</th>
                    <th>Tanggal Lahir</th>
                    <th>Jenis Kelamin</th>
                    <th>Alamat</th>
                    <th>Nomor Telepon</th>
                    <th>Email</th>
                    <th>Foto</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @if ($guru->isEmpty())
                    <tr>
                        <td colspan="11" class="text-center text-muted">
                            Data Guru Belum Tersedia
                        </td>
                    </tr>

                @endif
                @foreach ($guru as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nip }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->tempat_lahir }}</td>
                        <td>{{ $item->tanggal_lahir }}</td>
                        <td>{{ $item->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                        <td>{{ $item->alamat }}</td>
                        <td>{{ $item->no_telp }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->foto }}</td>
                        <td>
                            <a href="{{ route('guru.show', $item->id) }}" class="btn btn-primary">Detail</a>
                            <a href="{{ route('guru.edit', $item->id) }}" class="btn btn-warning">Edit</a>
                            <a href="javascript:;" onclick="handleDelete('{{ $item->id }}')" class="btn btn-danger">Hapus</a>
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
                    title: "Apakah kamu yakin ingin menghapus data ini?",
                    text: "Data yang dihapus tidak bisa dikembalikan lagi",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#dc3545",
                    cancelButtonColor: "#adb5bd",
                    confirmButtonText: "Iya, Hapus",
                    cancelButtonText: "Batal"
                }).then((result) => {
                    if (result.isConfirmed) {
                        var form = document.getElementById('form-delete');
                        form.setAttribute('action', '{{ url("/guru") }}/' + id);
                        form.submit();
                    }
                });
            }
    </script>
@endpush
