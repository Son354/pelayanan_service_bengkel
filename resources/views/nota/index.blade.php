@extends('layouts.admin')

@section('content')
<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800">{{ __('Tabel Nota') }}</h1>

@if (session('success'))
    <div class="alert alert-success border-left-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <a href="{{ route('nota.create') }}" class="btn btn-primary btn-icon-split">
            <span class="icon text-white-50">
                <i class="fas fa-plus"></i>
            </span>
            <span class="text">Buat Nota Baru</span>
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No. WO</th>
                        <th>Tanggal</th>
                        <th>No. Polisi</th>
                        <th>Mekanik</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($notas as $nota)
                        <tr>
                            <td>{{ $nota->nowo }}</td>
                            <td>{{ \Carbon\Carbon::parse($nota->tanggalinput)->format('d/m/Y') }}</td>
                            <td>{{ $nota->kendaraan->nopol ?? 'N/A' }}</td>
                            <td>{{ $nota->pegawai->namapegawai ?? 'N/A' }}</td>
                            <td>Rp {{ number_format($nota->total, 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('nota.show', $nota) }}" class="btn btn-info btn-circle btn-sm" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if(!$nota->isLocked())
                                <a href="{{ route('nota.edit', $nota) }}" class="btn btn-warning btn-circle btn-sm" title="Ubah">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('nota.destroy', $nota) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-circle btn-sm" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus nota ini?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data nota.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-4">
                {{ $notas->links() }}
            </div>
        </div>
    </div>
</div>
@endsection