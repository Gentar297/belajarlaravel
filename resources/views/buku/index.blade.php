@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Buku</h3>

        <a href="{{ route('buku.create') }}" class="btn btn-primary my-3">
            Tambahkan Baru
        </a>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Cover</th>
                    <th>Jumlah Halaman</th>
                    <th>Penerbit</th>
                    <th>Tahun Terbit</th>
                    <th>Sinopsis</th>
                    <th>Guru</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @if ($buku->isEmpty())
                    <tr>
                        <td colspan="10" class="text-center text-muted">
                            Data Buku Belum Tersedia
                        </td>
                    </tr>

                @endif
                @foreach ($buku as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->judul }}</td>
                        <td>{{ $item->penulis }}</td>
                        <td>{{ $item->cover }}</td>
                        <td>{{ $item->jumlah_halaman }}</td>
                        <td>{{ $item->penerbit }}</td>
                        <td>{{ $item->tahun_terbit }}</td>
                        <td>{{ $item->sinopsis }}</td>
                        <td>{{ $item->nama_guru ?? '-' }}</td>
                        <td>
                            <a href="{{ route('buku.show', $item->id) }}" class="btn btn-primary">Detail</a>
                            <a href="{{ route('buku.edit', $item->id) }}" class="btn btn-warning">Edit</a>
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
                        form.setAttribute('action', '{{ url("/buku") }}/' + id);
                        form.submit();
                    }
                });
            }
    </script>
@endpush
