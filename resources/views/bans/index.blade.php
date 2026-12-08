@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-light"><i class="fas fa-database text-primary me-2"></i> Daftar Stok Ban Motor</h3>
    <a href="{{ route('bans.create') }}" class="btn btn-primary shadow-[0_0_15px_rgba(37,99,235,0.5)] fw-bold px-4 py-2" style="background: #2563eb; border: none;">
        <i class="fas fa-plus me-2"></i> Tambah Data Ban
    </a>
</div>

<div class="card card-custom">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th class="px-4 py-3">No</th>
                        <th class="py-3">Kode Ban</th>
                        <th class="py-3">Merek</th>
                        <th class="py-3">Tipe</th>
                        <th class="py-3">Ukuran</th>
                        <th class="py-3">Stok</th>
                        <th class="py-3">Harga</th>
                        <th class="py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bans as $index => $ban)
                    <tr>
                        <td class="px-4">{{ $bans->firstItem() + $index }}</td>
                        <td><span class="badge bg-secondary text-light">{{ $ban->kode_ban }}</span></td>
                        <td class="fw-bold">{{ $ban->merek }}</td>
                        <td class="text-secondary">{{ $ban->tipe_ban }}</td>
                        <td class="text-secondary">{{ $ban->ukuran }}</td>
                        <td>
                            @if($ban->stok > 10)
                                <span class="badge badge-success px-2 py-1">{{ $ban->stok }} Pcs</span>
                            @else
                                <span class="badge badge-danger px-2 py-1">{{ $ban->stok }} Pcs</span>
                            @endif
                        </td>
                        <td class="text-info fw-bold">Rp {{ number_format($ban->harga, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <a href="{{ route('bans.edit', $ban->id) }}" class="btn btn-sm btn-outline-warning border-0" style="background: rgba(245, 158, 11, 0.2); color: #f59e0b;">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('bans.destroy', $ban->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm border-0" style="background: rgba(239, 68, 68, 0.2); color: #ef4444;" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-secondary">
                            <i class="fas fa-box-open fa-3x mb-3 text-dark"></i>
                            <p>Belum ada data ban motor.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-transparent border-top border-dark pt-3">
        {{ $bans->links() }}
    </div>
</div>
@endsection