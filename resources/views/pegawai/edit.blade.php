@extends('layouts.admin')

@section('title', 'Edit Pegawai')

@section('content')
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">{{ __('Edit Pegawai') }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('pegawai.update', $pegawai->idpegawai) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="idpegawai">{{ __('ID Pegawai') }}</label>
                    <input type="text" class="form-control" id="idpegawai" name="idpegawai" value="{{ $pegawai->idpegawai }}" readonly>
                </div>
                <div class="form-group">
                    <label for="namapegawai">{{ __('Nama Pegawai') }}</label>
                    <input type="text" class="form-control" id="namapegawai" name="namapegawai" value="{{ old('namapegawai', $pegawai->nama) }}" required>
                </div>
                <div class="form-group">
                    <label for="jabatan">{{ __('Jabatan') }}</label>
                    <textarea class="form-control" id="jabatan" name="jabatan" rows="3" required>{{ old('jabatan', $pegawai->jabatan) }}</textarea>
                </div>
                <div class="form-group">
                    <label for="nohp">{{ __('No HP') }}</label>
                    <textarea class="form-control" id="nohp" name="nohp" rows="3" required>{{ old('nohp', $pegawai->nohp) }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">{{ __('Update') }}</button>
                <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">{{ __('Batal') }}</a>
            </form>
        </div>
    </div>
@endsection