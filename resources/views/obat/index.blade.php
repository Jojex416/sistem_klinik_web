@extends('layouts.app')
@section('title', 'Data Obat')
@section('content')

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="bi bi-capsule me-2"></i>Data Obat</h6>
        <a href="{{ route('obat.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Tambah Obat
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Obat</th>
                        <th>Kategori</th>
                        <th>Satuan</th>
                        <th>Stok</th>
                        <th>Harga Jual</th>
                        <th>Expired</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($obats as $i => $o)
                    <tr>
                        <td>{{ $obats->firstItem() + $i }}</td>
                        <td><span class="badge bg-secondary">{{ $o->kode_obat }}</span></td>
                        <td>{{ $o->nama_obat }}</td>
                        <td>{{ $o->kategori }}</td>
                        <td>{{ $o->satuan }}</td>
                        <td>
                            @if($o->stok <= 10)
                                <span class="badge bg-danger">{{ $o->stok }}</span>
                            @else
                                <span class="badge bg-success">{{ $o->stok }}</span>
                            @endif
                        </td>
                        <td>Rp {{ number_format($o->harga_jual, 0, ',', '.') }}</td>
                        <td>
                            @if($o->expired_date)
                                {{ \Carbon\Carbon::parse($o->expired_date)->format('d/m/Y') }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('obat.edit', $o) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('obat.destroy', $o) }}" method="POST"
                                  class="d-inline" onsubmit="return confirm('Yakin hapus obat ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            <i class="bi bi-inbox" style="font-size:2rem"></i>
                            <p class="mt-2">Belum ada data obat.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $obats->links() }}
    </div>
</div>
@endsection