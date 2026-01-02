@extends('layouts.admin')

@section('content')
<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800">{{ __('Detail Nota') }} - {{ $nota->nowo }}</h1>

@if (session('success'))
    <div class="alert alert-success border-left-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger border-left-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<!-- Nota Details -->
<div class="row">
    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Nota & Kendaraan</h6>
            </div>
            <div class="card-body">
                <p><strong>No. WO:</strong> {{ $nota->nowo }}
                   @if($nota->status == 'Baru')
                        <span class="badge badge-primary">Baru</span>
                   @elseif($nota->status == 'Selesai')
                        <span class="badge badge-success">Selesai / Terkunci</span>
                   @endif
                </p>
                <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($nota->tanggalinput)->format('d F Y') }}</p>
                
                <hr>

                <!-- Status Control Actions -->
                @if($nota->status == 'Baru')
                    <form action="{{ route('nota.updateStatus', $nota) }}" method="POST" class="mb-3">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="Selesai">
                        <button type="submit" class="btn btn-success btn-block" onclick="return confirm('Apakah Anda yakin ingin memvalidasi nota ini? Nota yang sudah selesai tidak dapat diubah lagi itemnya.')">
                            <i class="fas fa-check-circle"></i> Validasi / Selesai
                        </button>
                    </form>
                @elseif($nota->status == 'Selesai' && auth()->user()->hasRole('admin'))
                    <form action="{{ route('nota.updateStatus', $nota) }}" method="POST" class="mb-3">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="Baru">
                        <button type="submit" class="btn btn-warning btn-block" onclick="return confirm('Buka kunci nota ini? Ini akan memungkinkan perubahan data kembali.')">
                            <i class="fas fa-lock-open"></i> Buka Kunci (Admin Only)
                        </button>
                    </form>
                @endif

                <p><strong>No. Polisi:</strong> {{ $nota->kendaraan->nopol ?? 'N/A' }}</p>
                <p><strong>Kendaraan:</strong> {{ $nota->kendaraan->merk ?? '' }} {{ $nota->kendaraan->tipe ?? '' }} ({{ $nota->kendaraan->tahun ?? '' }})</p>
                <p><strong>Pemilik:</strong> {{ $nota->kendaraan->pemilik->nama ?? 'N/A' }}</p>
                <p><strong>Alamat Pemilik:</strong> {{ $nota->kendaraan->pemilik->alamat ?? 'N/A' }}</p>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Mekanik & Keluhan</h6>
            </div>
            <div class="card-body">
                <p><strong>Mekanik:</strong> {{ $nota->pegawai->namapegawai ?? 'N/A' }}</p>
                <hr>
                <p><strong>Keluhan:</strong></p>
                <p>{{ $nota->keluhan ?? 'Tidak ada keluhan' }}</p>
                <p><strong> Lokasi Pit:</strong></p>
                <p>{{ $nota->peron ?? 'Belum ditentukan' }}</p>
                <p><strong>Standar Pengerjaan:</strong></p>
                <p>{!! nl2br(e($nota->standar_pengerjaan ?? 'Belum ada info standar pengerjaan')) !!}</p>
            </div>
        </div>
    </div>
</div>

<!-- Detail Items -->
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Detail Item (Spare Part & Jasa)</h6>
    </div>
    <div class="card-body">
        <!-- Add Item Form -->
        <div class="mb-4">
            @if(!$nota->isLocked())
            <h6 class="font-weight-bold">Tambah Item</h6>
            <form action="{{ route('nota.detail.store', $nota) }}" method="POST" class="form-inline">
                @csrf
                <div class="form-group mr-2">
                    <label for="nomorbarangdanjasa" class="sr-only">Item</label>
                    <select name="nomorbarangdanjasa" id="nomorbarangdanjasa" class="form-control" required>
                        <option value="">Pilih Spare Part / Jasa</option>
                        @foreach($spareparts as $item)
                            <option value="{{ $item->nomorbarangdanjasa }}">{{ $item->namabarangdanjasa }} ({{ $item->jenis }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group mr-2">
                    <label for="quantity" class="sr-only">Jumlah</label>
                    <input type="number" name="quantity" id="quantity" class="form-control" placeholder="Jumlah" value="1" min="1" required>
                </div>
                <button type="submit" class="btn btn-success">Tambah</button>
            </form>
            @endif
        </div>

        <!-- Items Table -->
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                 <thead>
                    <tr>
                        <th>Nama Item</th>
                        <th>Jenis</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $detailTotal = 0; @endphp
                    @forelse ($nota->detailNota as $detail)
                    @php
                        $subtotal = $detail->subtotal;
                        // Hitung harga satuan historis dari subtotal / quantity
                        $hargaSatuan = $detail->quantity > 0 ? $detail->subtotal / $detail->quantity : 0;
                        $detailTotal += $subtotal;
                    @endphp
                    <tr>
                        <td>{{ $detail->sparepartDanJasa->namabarangdanjasa ?? 'N/A' }}</td>
                        <td>{{ $detail->sparepartDanJasa->jenis ?? 'N/A' }}</td>
                        <td>Rp {{ number_format($hargaSatuan, 0, ',', '.') }}</td>
                        <td>{{ $detail->quantity }}</td>
                        <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                        <td>
                            @if(!$nota->isLocked())
                            <form action="{{ route('nota.detail.destroy', ['nota' => $nota, 'detail' => $detail->id]) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-circle btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus item ini?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @else
                                <span class="badge badge-secondary">Terkunci</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Belum ada item.</td>
                    </tr>
                    @endforelse
                </tbody>
                
            </table>
        </div>
    </div>
</div>

<!-- Total Calculation -->
<div class="row justify-content-end">
    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Kalkulasi Total</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                     <table class="table">
                        <tbody>
                            <tr>
                                <th>Total Biaya Spare Part & Jasa</th>
                                <td>Rp {{ number_format($detailTotal, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th>Subtotal Lain-lain</th>
                                <td>Rp {{ number_format($nota->subtotalsparepart + $nota->subtotalservice, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th class="font-weight-bold">Grand Total</th>
                                <td class="font-weight-bold">Rp {{ number_format($nota->total, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Action Buttons -->
<div class="mb-4">
    <a href="{{ route('nota.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali ke Daftar Nota
    </a>
    @if(!$nota->isLocked())
    <a href="{{ route('nota.edit', $nota) }}" class="btn btn-warning">
        <i class="fas fa-edit"></i> Ubah Nota
    </a>
    @endif
    <a href="{{ route('nota.print', $nota) }}" class="btn btn-info" target="_blank">
        <i class="fas fa-print"></i> Cetak Nota
    </a>
</div>
@endsection