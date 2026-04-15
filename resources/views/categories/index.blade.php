@extends('layout.app')

@section('title', 'Data Kategori')

@section('content')
<div class="container-fluid">
    <div class="card bg-light-info shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Kategori</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted" href="/">Dashboard</a></li>
                            <li class="breadcrumb-item" aria-current="page">Data Kategori</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-center mb-n5">
                    <img src="{{ asset('assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4">
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="card-title mb-0 fw-semibold">Daftar Kategori</h5>
            <a href="/categories/create" class="btn btn-primary d-flex align-items-center">
                <i class="ti ti-plus me-2 fs-4"></i> Tambah Kategori
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-dark">
                        <tr>
                            <th class="ps-4" width="80">No</th>
                            <th>Nama Kategori</th>
                            <th>Slug</th>
                            <th class="text-center" width="200">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                        <tr>
                            <td class="ps-4">{{ $loop->iteration }}</td>
                            <td>
                                <h6 class="fw-semibold mb-0">{{ $category->name }}</h6>
                            </td>
                            <td>
                                <span class="badge bg-light-primary text-primary fw-semibold fs-2">{{ $category->slug }}</span>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="/categories/{{ $category->id }}/edit" 
                                       class="btn btn-sm btn-light-warning text-warning" 
                                       data-bs-toggle="tooltip" title="Edit">
                                        <i class="ti ti-edit fs-5"></i>
                                    </a>

                                    <form action="/categories/{{ $category->id }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light-danger text-danger" data-bs-toggle="tooltip" title="Hapus">
                                            <i class="ti ti-trash fs-5"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center p-5">
                                <div class="mb-3">
                                    <i class="ti ti-database-off fs-10 text-muted"></i>
                                </div>
                                <h5 class="text-muted">Belum ada data kategori.</h5>
                                <p class="text-muted">Silakan klik tombol "Tambah Kategori" untuk memulai.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection