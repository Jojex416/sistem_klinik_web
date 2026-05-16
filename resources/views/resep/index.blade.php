@extends('layouts.app')
@section('title', 'Daftar Resep')
@section('content')

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">
            <i class="bi bi-file-medical-fill me-2 text-primary"></i>Daftar Resep
        </h6>
        @if(auth()->user()->role === 'dokter')
        <a href="{{ route('resep.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Buat Resep
        </a>
        @endif
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Pasien</th>
                        <th>Dokter</th>
                        <th>Diagnosa</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reseps as $i => $r)
                    <tr>
                        <td>{{ $reseps->firstItem() + $i }}</td>
                        <td>{{ \Carbon\Carbon::parse($r->tanggal)->format('d/m/Y') }}</td>
                        <td>
                            <div style="font-weight:700;font-size:13px">{{ $r->pasien->nama }}</div>
                            <div style="font-size:11px;color:#94a3b8">{{ $r->pasien->no_rm }}</div>
                        </td>
                        <td>{{ $r->dokter->name }}</td>
                        <td style="max-width:200px;font-size:13px">
                            {{ \Illuminate\Support\Str::limit($r->diagnosa, 50) }}
                        </td>
                        <td>
                            @if($r->status === 'menunggu')
                                <span class="badge rounded-pill"
                                      style="background:#fff8e6;color:#d97706;font-size:11px;padding:5px 12px;font-weight:700">
                                    <i class="bi bi-clock-fill me-1"></i>Menunggu
                                </span>
                            @elseif($r->status === 'diproses')
                                <span class="badge rounded-pill"
                                      style="background:#eff6ff;color:#0b5ed7;font-size:11px;padding:5px 12px;font-weight:700">
                                    <i class="bi bi-arrow-repeat me-1"></i>Diproses
                                </span>
                            @else
                                <span class="badge rounded-pill"
                                      style="background:#f0fdf4;color:#16a34a;font-size:11px;padding:5px 12px;font-weight:700">
                                    <i class="bi bi-check-circle-fill me-1"></i>Selesai
                                </span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('resep.show', $r) }}"
                               class="btn btn-sm"
                               style="background:#eff6ff;color:#0b5ed7;border:1px solid #bfdbfe;font-weight:700;border-radius:8px">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                            @if(in_array(auth()->user()->role, ['apoteker','admin']) && $r->status === 'menunggu')
                            <form action="{{ route('resep.selesai', $r) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Tandai resep ini selesai? Stok obat akan dikurangi!')">
                                @csrf
                                <button class="btn btn-sm"
                                        style="background:#f0fdf4;color:#16a34a;border:1px solid #86efac;font-weight:700;border-radius:8px">
                                    <i class="bi bi-check-circle"></i> Selesai
                                </button>
                            </form>
                            @endif
                            @if(auth()->user()->role === 'admin')
                            <form action="{{ route('resep.destroy', $r) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus resep ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-file-medical" style="font-size:2.5rem"></i>
                            <p class="mt-2 mb-0">Belum ada data resep.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $reseps->links() }}
    </div>
</div>
@endsection