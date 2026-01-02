@extends('layouts.admin')

@section('title', 'Tambah Kendaraan')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">{{ __('Tambah Kendaraan') }}</h1>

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
            <form action="{{ route('kendaraan.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="nopol">{{ __('No. Polisi') }}</label>
                    <input type="text" class="form-control" id="nopol" name="nopol" value="{{ old('nopol') }}" required>
                </div>
                <div class="form-group">
                    <label for="merk">{{ __('Merk') }}</label>
                    <select class="form-control" id="merk" name="merk" required>
                        <option value="">-- Pilih Merk --</option>
                        <option value="Toyota" {{ old('merk') == 'Toyota' ? 'selected' : '' }}>Toyota</option>
                        <option value="Honda" {{ old('merk') == 'Honda' ? 'selected' : '' }}>Honda</option>
                        <option value="Suzuki" {{ old('merk') == 'Suzuki' ? 'selected' : '' }}>Suzuki</option>
                        <option value="Mitsubishi" {{ old('merk') == 'Mitsubishi' ? 'selected' : '' }}>Mitsubishi</option>
                        <option value="Daihatsu" {{ old('merk') == 'Daihatsu' ? 'selected' : '' }}>Daihatsu</option>
                        <option value="Nissan" {{ old('merk') == 'Nissan' ? 'selected' : '' }}>Nissan</option>
                        <!-- Tambahkan merk lain di sini -->
                    </select>
                </div>
                <div class="form-group">
                    <label for="tipe">{{ __('Tipe') }}</label>
                    <select class="form-control" id="tipe" name="tipe" required>
                        <option value="">-- Pilih Tipe --</option>
                        <option value="MPV" {{ old('tipe') == 'MPV' ? 'selected' : '' }}>MPV</option>
                        <option value="SUV" {{ old('tipe') == 'SUV' ? 'selected' : '' }}>SUV</option>
                        <option value="Sedan" {{ old('tipe') == 'Sedan' ? 'selected' : '' }}>Sedan</option>
                        <option value="Hatchback" {{ old('tipe') == 'Hatchback' ? 'selected' : '' }}>Hatchback</option>
                        <option value="LCGC" {{ old('tipe') == 'LCGC' ? 'selected' : '' }}>LCGC</option>
                        <!-- Tambahkan tipe lain di sini -->
                    </select>
                </div>
                <div class="form-group">
                    <label for="unit">{{ __('Unit') }}</label>
                    <select class="form-control" id="unit" name="unit" required>
                        <option value="">-- Pilih Unit --</option>
                        <option value="Avanza" {{ old('unit') == 'Avanza' ? 'selected' : '' }}>Avanza</option>
                        <option value="Xenia" {{ old('unit') == 'Xenia' ? 'selected' : '' }}>Xenia</option>
                        <option value="Innova" {{ old('unit') == 'Innova' ? 'selected' : '' }}>Innova</option>
                        <option value="Mobilio" {{ old('unit') == 'Mobilio' ? 'selected' : '' }}>Mobilio</option>
                        <option value="Ertiga" {{ old('unit') == 'Ertiga' ? 'selected' : '' }}>Ertiga</option>
                        <!-- Tambahkan unit lain di sini -->
                    </select>
                </div>
                <div class="form-group">
                    <label for="tahun">{{ __('Tahun') }}</label>
                    <input type="number" class="form-control" id="tahun" name="tahun" value="{{ old('tahun') }}" required>
                </div>
                <div class="form-group">
                    <label for="idpemilik">{{ __('Pemilik') }}</label>
                    <select class="form-control" id="idpemilik" name="idpemilik" required>
                        <option value="">-- Pilih Pemilik --</option>
                        @foreach ($pemiliks as $pemilik)
                            <option value="{{ $pemilik->idpemilik }}" {{ old('idpemilik') == $pemilik->idpemilik ? 'selected' : '' }}>
                                {{ $pemilik->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">{{ __('Simpan') }}</button>
                <a href="{{ route('kendaraan.index') }}" class="btn btn-secondary">{{ __('Batal') }}</a>
            </form>
        </div>
    </div>
@endsection