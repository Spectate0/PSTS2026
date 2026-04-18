@extends('layouts.app')
@section('title', 'Tambah Kelas Baru')
@section('content')
<div class="container-fluid">
    {{-- BREADCRUMB --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('grades.index') }}">Kelas</a></li>
            <li class="breadcrumb-item active">Tambah Kelas</li>
        </ol>
    </nav>

    {{-- FORM CARD --}}
    <div class="row justify-content-center">
        <div class="col-xl-6 col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-plus-circle me-2"></i>Tambah Kelas Baru
                    </h6>
                    <a href="{{ route('grades.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('grades.store') }}" method="POST">
                        @csrf
                        
                        {{-- NAMA KELAS --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold">Nama Kelas <span class="text-danger">*</span></label>
                            <input type="text" 
                                   name="name" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name') }}" 
                                   placeholder="Contoh: X IPA 1" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- DESKRIPSI --}}
                        <div class="mb-4">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" 
                                      rows="4" 
                                      class="form-control @error('description') is-invalid @enderror" 
                                      placeholder="Deskripsi singkat kelas...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- SLUG AUTO --}}
                        <div class="mb-4">
                            <label class="form-label">Slug (Otomatis)</label>
                            <input type="text" 
                                   name="slug" 
                                   id="slug" 
                                   class="form-control bg-light" 
                                   value="{{ old('slug') }}" readonly>
                            <small class="text-muted">Slug akan otomatis dibuat dari nama kelas</small>
                        </div>

                        {{-- BUTTONS --}}
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i>Simpan Kelas
                            </button>
                            <a href="{{ route('grades.index') }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-times me-2"></i>Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelector('input[name="name"]').addEventListener('input', function() {
    let slug = this.value.toLowerCase().trim()
        .replace(/[^\w\s-]/g, '')
        .replace(/[\s_-]+/g, '-')
        .replace(/^-+|-+$/g, '');
    document.getElementById('slug').value = slug;
});
</script>
@endsection