@extends('layout.app')

@section('title', 'Riwayat Stok Produk')

@section('content')
<div class="animate-pro">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-800 mb-1">Riwayat Pergerakan Stok</h4>
            <p class="text-muted small mb-0">Audit lengkap semua perubahan stok produk.</p>
        </div>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary rounded-pill px-4 fw-bold">
            <i class="ti ti-arrow-left me-2"></i> Kembali ke Produk
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 border-0 text-muted small fw-800">WAKTU</th>
                            <th class="py-3 border-0 text-muted small fw-800">NAMA PRODUK</th>
                            <th class="py-3 border-0 text-muted small fw-800 text-center">STATUS</th>
                            <th class="py-3 border-0 text-muted small fw-800 text-center">JUMLAH</th>
                            <th class="py-3 border-0 text-muted small fw-800 text-center">STOK SEBELUM</th>
                            <th class="py-3 border-0 text-muted small fw-800 text-center">STOK SESUDAH</th>
                            <th class="pe-4 py-3 border-0 text-muted small fw-800">KETERANGAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($histories as $h)
                        <tr>
                            <td class="ps-4 py-3">
                                <div class="fw-bold text-dark" style="font-size: 13px;">{{ $h->created_at->format('d M Y') }}</div>
                                <div class="text-muted" style="font-size: 11px;">{{ $h->created_at->format('H:i:s') }}</div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $h->nama_produk }}</div>
                                @if($h->product)
                                    <div class="text-muted" style="font-size: 11px;">ID #{{ $h->product_id }}</div>
                                @else
                                    <div class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-2 py-1" style="font-size: 10px;">Produk Dihapus</div>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($h->status == 'masuk')
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 fw-800 text-uppercase" style="font-size: 10px; letter-spacing: 0.5px;">
                                        <i class="ti ti-arrow-bar-to-down me-1"></i> Masuk
                                    </span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2 fw-800 text-uppercase" style="font-size: 10px; letter-spacing: 0.5px;">
                                        <i class="ti ti-arrow-bar-to-up me-1"></i> Keluar
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="fw-800 fs-5 {{ $h->status == 'masuk' ? 'text-success' : 'text-danger' }}">
                                    {{ $h->status == 'masuk' ? '+' : '-' }}{{ $h->jumlah }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border rounded-pill px-3 py-2 fw-bold">{{ $h->stok_sebelum }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $h->stok_sesudah <= 5 ? 'bg-danger bg-opacity-10 text-danger' : 'bg-success bg-opacity-10 text-success' }} rounded-pill px-3 py-2 fw-bold">{{ $h->stok_sesudah }}</span>
                            </td>
                            <td class="pe-4">
                                <span class="text-muted small">{{ $h->keterangan ?? '-' }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="ti ti-history fs-1 d-block mb-2 opacity-25"></i>
                                Belum ada riwayat pergerakan stok.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($histories->hasPages())
        <div class="card-footer bg-white border-0 p-4">
            {{ $histories->links() }}
        </div>
        @endif
    </div>
</div>

<style>
    .fw-800 { font-weight: 800; }
    .table > :not(caption) > * > * { padding-top: 0.85rem; padding-bottom: 0.85rem; }
</style>
@endsection
