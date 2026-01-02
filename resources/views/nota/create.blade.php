@extends('layouts.admin')

@section('content')
<!-- Page Heading -->
<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800">{{ __('Buat Nota Baru') }}</h1>

@if (session('success'))
    <div class="alert alert-success border-left-success" role="alert">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger border-left-danger" role="alert">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger border-left-danger" role="alert">
        <ul class="pl-4 my-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="{{ route('nota.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="nopol">Kendaraan (No. Polisi - Nama Pemilik)</label>
                <select id="nopol" name="nopol" class="form-control">
                    <option value="">Pilih Kendaraan</option>
                    @foreach ($kendaraans as $kendaraan)
                        <option value="{{ $kendaraan->nopol }}" {{ old('nopol') == $kendaraan->nopol ? 'selected' : '' }}>
                            {{ $kendaraan->nopol }} - {{ $kendaraan->pemilik->nama ?? 'Pemilik tidak diketahui' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="idpegawai">Pegawai</label>
                <select id="idpegawai" name="idpegawai" class="form-control">
                    <option value="">Pilih Pegawai</option>
                    @foreach ($pegawais as $pegawai)
                        <option value="{{ $pegawai->idpegawai }}" {{ old('idpegawai') == $pegawai->idpegawai ? 'selected' : '' }}>
                            {{ $pegawai->namapegawai }} - ({{ $pegawai->jabatan }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="keluhan">Keluhan</label>
                <input list="keluhan-options" id="keluhan" name="keluhan" class="form-control" value="{{ old('keluhan') }}" placeholder="Pilih atau ketik keluhan...">
                <datalist id="keluhan-options">
                    @foreach ($keluhanOptions as $option)
                        <option value="{{ $option }}">
                    @endforeach
                </datalist>
            </div>

            <div class="form-group">
                <label for="peron">Peron (Lokasi Pit)</label>
                <select id="peron" name="peron" class="form-control">
                    <option value="">Pilih Peron</option>
                    @foreach ($peronOptions as $option)
                        <option value="{{ $option }}" {{ old('peron') == $option ? 'selected' : '' }}>{{ $option }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="standar_pengerjaan">Standar Pengerjaan (Job Schedule)</label>
                <textarea class="form-control" id="standar_pengerjaan" name="standar_pengerjaan" rows="3" placeholder="Masukkan detail standar pengerjaan...">{{ old('standar_pengerjaan') }}</textarea>
            </div>

            <div class="form-group">
                    <label for="subtotalsparepart">Sub total Sparepart</label>
                    <input type="number" class="form-control @error('subtotalsparepart') is-invalid @enderror" id="subtotalsparepart" name="subtotalsparepart" value="{{ old('subtotalsparepart') }}" required>
                    @error('subtotalsparepart')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            <div class="form-group">
                    <label for="subtotalservice">Sub total Service</label>
                    <input type="number" class="form-control @error('subtotalservice') is-invalid @enderror" id="subtotalservice" name="subtotalservice" value="{{ old('subtotalservice') }}" required>
                    @error('subtotalservice')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('nota.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection