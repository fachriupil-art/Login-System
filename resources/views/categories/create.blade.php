@extends('layout.app')

@section('title', 'Tambah Kategori')

@section('content')
<div class="container-fluid">
    <div class="card bg-light-info shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Tambah Kategori</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted" href="/categories">Daftar Kategori</a></li>
                            <li class="breadcrumb-item" aria-current="page">Tambah Baru</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 fw-semibold">Form Kategori Baru</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('categories.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Nama Kategori</label>
                            <input type="text" 
                                   name="name" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   placeholder="Misal: Elektronik, Makanan, dsb." 
                                   value="{{ old('name') }}" 
                                   required 
                                   autofocus>
                            
                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text text-muted">
                                Nama kategori akan digunakan untuk mengelompokkan produk Anda.
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="ti ti-device-floppy me-1 fs-4"></i> Simpan
                            </button>
                            <a href="{{ route('categories.index') }}" class="btn btn-light-danger text-danger px-4">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6 d-none d-md-block">
            <div class="card border-0 shadow-none bg-transparent">
                <div class="card-body text-center mt-4">
                    <i class="ti ti-category fs-10 text-primary opacity-25"></i>
                    <p class="text-muted mt-3">Pastikan nama kategori belum pernah terdaftar sebelumnya untuk menghindari duplikasi data.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection