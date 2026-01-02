@extends('layouts.admin')

@section('title', 'Edit Pemilik')

@section('content')
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">{{ __('Edit Pemilik') }}</h1>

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
            <form action="{{ route('pemilik.update', $pemilik->idpemilik) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="idpemilik">{{ __('ID Pemilik') }}</label>
                    <input type="text" class="form-control" id="idpemilik" name="idpemilik" value="{{ $pemilik->idpemilik }}" readonly>
                </div>
                <div class="form-group">
                    <label for="namapemilik">{{ __('Nama Pemilik') }}</label>
                    <input type="text" class="form-control" id="namapemilik" name="namapemilik" value="{{ old('namapemilik', $pemilik->nama) }}" required>
                </div>
                <div class="form-group">
                    <label for="alamatpemilik">{{ __('Alamat') }}</label>
                    <textarea class="form-control" id="alamatpemilik" name="alamatpemilik" rows="3" required>{{ old('alamatpemilik', $pemilik->alamat) }}</textarea>
                </div>
                <div class="form-group">
                    <label for="nohp">{{ __('No HP') }}</label>
                    <input type="text" class="form-control" id="nohp" name="nohp" value="{{ old('nohp', $pemilik->nohp) }}">
                </div>
                <button type="submit" class="btn btn-primary">{{ __('Update') }}</button>
                <a href="{{ route('pemilik.index') }}" class="btn btn-secondary">{{ __('Batal') }}</a>
            </form>
        </div>
    </div>
@endsection