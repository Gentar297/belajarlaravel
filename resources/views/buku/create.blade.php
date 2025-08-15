@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Tambahkan Data Buku</h3>

        <div class="row">
            <div class="col-md-6">
                <form action="{{ route('buku.store') }}" method="POST">
                    @csrf

                    <div class="card card-body">
                        <div class="form-group mb-3">
                            <label for="judul" class="form-label">Judul</label>
                            <input type="text" name="judul" id="judul" class="form-control" />
                            @error('judul')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="penulis" class="form-label">Penulis</label>
                            <input type="text" name="penulis" id="penulis" class="form-control" />
                            @error('penulis')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="cover" class="form-label">Cover</label>
                            <input type="file" name="cover" id="cover" class="form-control" accept="image/*" />
                            @error('cover')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="jumlah_halaman" class="form-label">Jumlah Halaman</label>
                            <input type="number" name="jumlah_halaman" id="jumlah_halaman" class="form-control" />
                            @error('jumlah_halaman')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="penerbit" class="form-label">Penerbit</label>
                            <input type="text" name="penerbit" id="penerbit" class="form-control" />
                            @error('penerbit')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                            <input type="year" name="tahun_terbit" id="tahun_terbit" class="form-control" />
                            @error('tahun_terbit')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="sinopsis" class="form-label">Sinopsis</label>
                            <textarea name="sinopsis" id="sinopsis" class="form-control"></textarea>
                            @error('sinopsis')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                                <label for="nip" class="form-label">Guru</label>
                                <select name="nip" id="nip" class="form-select">
                                    <option value="">Pilih Guru</option>
                                    @foreach ($guru as $item)
                                        <option value="{{ $item->id }}">{{ $item->nama }}</option>
                                    @endforeach
                                </select>
                                @error('nip')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        <div class="flex">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ route('buku.index') }}" class="btn btn-secondary">
                            Batal
                        </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
