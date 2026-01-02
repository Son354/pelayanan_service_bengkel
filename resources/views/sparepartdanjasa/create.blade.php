@extends('layouts.admin')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">{{ __('Tambah Sparepart dan Jasa') }}</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">{{ __('Form Tambah Data') }}</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('sparepartdanjasa.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="nomorbarangdanjasa">Nomor Barang/Jasa</label>
                    <input type="text" class="form-control @error('nomorbarangdanjasa') is-invalid @enderror" id="nomorbarangdanjasa" name="nomorbarangdanjasa" value="{{ old('nomorbarangdanjasa') }}" required>
                    @error('nomorbarangdanjasa')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="namabarangdanjasa">Nama Barang/Jasa</label>
                    <input type="text" class="form-control @error('namabarangdanjasa') is-invalid @enderror" id="namabarangdanjasa" name="namabarangdanjasa" value="{{ old('namabarangdanjasa') }}" required>
                    @error('namabarangdanjasa')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="jenis">Jenis</label>
                    <select class="form-control @error('jenis') is-invalid @enderror" id="jenis" name="jenis" required>
                        <option value="Sparepart" {{ old('jenis') == 'Sparepart' ? 'selected' : '' }}>Sparepart</option>
                        <option value="Jasa" {{ old('jenis') == 'Jasa' ? 'selected' : '' }}>Jasa</option>
                    </select>
                    @error('jenis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="harga">Harga</label>
                    <input type="number" class="form-control @error('harga') is-invalid @enderror" id="harga" name="harga" value="{{ old('harga') }}" required>
                    @error('harga')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="stok">Stok</label>
                    <input type="number" class="form-control @error('stok') is-invalid @enderror" id="stok" name="stok" value="{{ old('stok') }}">
                    <small class="form-text text-muted">Kosongkan jika jenisnya adalah Jasa.</small>
                    @error('stok')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('sparepartdanjasa.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection