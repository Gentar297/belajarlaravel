@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Edit Guru</h3>
        <a href="{{ route('guru.index') }}" class="btn btn-primary my-3">Kembali</a>
        <div class="row">
            <div class="col-md-6">
                <div class="card card-body">
                    <form action="{{ route('guru.update', $guru->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group mb-3">
                            <label for="nip">NIP</label>
                            <input type="text" name="nip" id="nip" value="{{ $guru->nip }}" class="form-control" />
                            @error('nip')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="nama">Nama</label>
                            <input type="text" name="nama" id="nama" value="{{ $guru->nama }}" class="form-control" />
                            @error('nama')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="tempat_lahir">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" id="tempat_lahir" value="{{ $guru->tempat_lahir }}" class="form-control" />
                            @error('tempat_lahir')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="tanggal_lahir">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="{{ $guru->tanggal_lahir }}" class="form-control" />
                            @error('tanggal_lahir')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="jenis_kelamin">Jenis Kelamin</label>
                            <div class="form-check">
                                <input type="radio" class="form-check-input" name="jenis_kelamin" id="jenis_kelamin_l" value="L" @if ($guru->jenis_kelamin == 'L') checked @endif />
                                <label for="jenis_kelamin_l" class="form-check-label">Laki-laki</label>
                            </div>
                            <div class="form-check">
                                <input type="radio" class="form-check-input" name="jenis_kelamin" id="jenis_kelamin_p" value="P" @if ($guru->jenis_kelamin == 'P') checked @endif />
                                <label for="jenis_kelamin_p" class="form-check-label">Perempuan</label>
                            </div>
                            @error('jenis_kelamin')
                            <span class="text-danger">{{ $massage }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="alamat">Alamat</label>
                            <textarea name="alamat" id="alamat" class="form-control">{{ $guru->alamat }}</textarea>
                            @error('alamat')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="no_telp">Nomor Telepon</label>
                            <input type="number" name="no_telp" id="no_telp" value="{{ $guru->no_telp }}" class="form-control" />
                            @error('no_telp')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="email">Email</label>
                            <input type="email" name="email" id="email" value="{{ $guru->email }}" class="form-control" />
                            @error('email')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="foto">Foto</label>
                            <input type="file" name="foto" id="foto" value="{{ $guru->foto }}" class="form-control" accept="image/*" />
                            @error('foto')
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
