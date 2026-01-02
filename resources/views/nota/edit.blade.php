@extends('layouts.admin')

@section('content')
<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800">{{ __('Ubah Nota') }} - {{ $nota->nowo }}</h1>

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
        <form action="{{ route('nota.update', $nota) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="nopol">Kendaraan (No. Polisi - Nama Pemilik)</label>
                <select id="nopol" name="nopol" class="form-control">
                    @foreach ($kendaraans as $kendaraan)
                        <option value="{{ $kendaraan->nopol }}" {{ old('nopol', $nota->nopol) == $kendaraan->nopol ? 'selected' : '' }}>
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
                        <option value="{{ $pegawai->idpegawai }}" {{ old('idpegawai', $nota->idpegawai) == $pegawai->idpegawai ? 'selected' : '' }}>
                            {{ $pegawai->namapegawai }} - ({{ $pegawai->jabatan }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="keluhan">Keluhan</label>
                <input list="keluhan-options" id="keluhan" name="keluhan" class="form-control" value="{{ old('keluhan', $nota->keluhan) }}" placeholder="Pilih atau ketik keluhan...">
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
                        <option value="{{ $option }}" {{ old('peron', $nota->peron) == $option ? 'selected' : '' }}>{{ $option }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="standar_pengerjaan">Standar Pengerjaan (Job Schedule)</label>
                <textarea class="form-control" id="standar_pengerjaan" name="standar_pengerjaan" rows="3" placeholder="Masukkan detail standar pengerjaan...">{{ old('standar_pengerjaan', $nota->standar_pengerjaan) }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="subtotalsparepart">Subtotal Sparepart</label>
                        <input type="number" name="subtotalsparepart" id="subtotalsparepart" value="{{ old('subtotalsparepart', $nota->subtotalsparepart) }}" class="form-control">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="subtotalservice">Subtotal Service</label>
                        <input type="number" name="subtotalservice" id="subtotalservice" value="{{ old('subtotalservice', $nota->subtotalservice) }}" class="form-control">
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('nota.show', $nota->nowo) }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection