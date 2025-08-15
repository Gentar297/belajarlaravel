@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Edit Buku</h3>
        <a href="{{ route('buku.index') }}" class="btn btn-primary my-3">Kembali</a>
        <div class="row">
            <div class="col-md-6">
                <div class="card card-body">
                    <form action="{{ route('buku.update', $buku->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group mb-3">
                            <label for="judul">Judul</label>
                            <input type="text" name="judul" id="judul" value="{{ $buku->judul }}" class="form-control" />
                            @error('judul')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="penulis">Penulis</label>
                            <input type="text" name="penulis" id="penulis" value="{{ $buku->penulis }}" class="form-control" />
                            @error('penulis')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="cover">Cover</label>
                            <input type="file" name="cover" id="cover" value="{{ $buku->cover }}" class="form-control" accept="image/*" />
                            @error('cover')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="jumlah_halaman">Jumlah Halaman</label>
                            <input type="number" name="jumlah_halaman" id="jumlah_halaman" value="{{ $buku->jumlah_halaman }}" class="form-control" />
                            @error('jumlah_halaman')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="penerbit">Penerbit</label>
                            <input type="text" name="penerbit" id="penerbit" value="{{ $buku->penerbit }}" class="form-control" />
                            @error('penerbit')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="tahun_terbit">Tahun Terbit</label>
                            <input type="year" name="tahun_terbit" id="tahun_terbit" value="{{ $buku->tahun_terbit }}" class="form-control" />
                            @error('tahun_terbit')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="sinopsis">Sinopsis</label>
                            <textarea name="sinopsis" id="sinopsis" class="form-control">{{ $buku->sinopsis }}</textarea>
                            @error('sinopsis')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                                <label for="nip" class="form-label">Guru</label>
                                <select name="nip" id="nip" class="form-select">
                                    <option value="">Pilih Guru</option>
                                    @foreach ($buku as $buku)
                                        <option value="{{ $buku->id }}" {{ $buku->nip == $buku->id ? 'selected' : '' }}>{{ $buku->nama }}</option>
                                    @endforeach
                                </select>
                                @error('nip')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <button type="reset" class="btn btn-secondary">Reset</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
