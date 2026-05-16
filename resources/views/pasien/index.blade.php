@extends('layouts.app')
@section('title', 'Data Pasien')
@section('content')

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="bi bi-person-vcard-fill me-2"></i>Data Pasien</h6>
        <a href="{{ route('pasien.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Tambah Pasien
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>No. RM</th>
                        <th>Nama</th>
                        <th>JK</th>
                        <th>Tgl Lahir</th>
                        <th>Telepon</th>
                        <th>Penyakit</th>
                        <th>Keluhan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pasiens as $i => $p)
                    <tr>
                        <td>{{ $pasiens->firstItem() + $i }}</td>
                        <td><span class="badge bg-secondary">{{ $p->no_rm }}</span></td>
                        <td>{{ $p->nama }}</td>
                        <td>
                            @if($p->jenis_kelamin == 'L')
                                <span class="badge bg-info">Laki-laki</span>
                            @else
                                <span class="badge" style="background:#e91e8c;color:white">Perempuan</span>
                            @endif
                        </td>
                        <td>{{ \Carbon\Carbon::parse($p->tanggal_lahir)->format('d/m/Y') }}</td>
                        <td>{{ $p->telepon ?? '-' }}</td>
                        <td>
                            @if($p->jenis_penyakit)
                                <span class="badge bg-warning text-dark">{{ $p->jenis_penyakit }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td style="max-width:200px">
                            <span style="font-size:12px;color:#718096">
                                {{ $p->keluhan ? \Illuminate\Support\Str::limit($p->keluhan, 40) : '-' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('pasien.edit', $p) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('pasien.destroy', $p) }}" method="POST"
                                  class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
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
                            <p class="mt-2">Belum ada data pasien.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $pasiens->links() }}
    </div>
</div>
@endsection