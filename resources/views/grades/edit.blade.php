@extends('layouts.app')
@section('title', 'Edit Kelas - ' . $grade->name)
@section('content')
<div class="container-fluid">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('grades.index') }}">Kelas</a></li>
            <li class="breadcrumb-item active">Edit {{ $grade->name }}</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-xl-6 col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-warning">
                        <i class="fas fa-edit me-2"></i>Edit Kelas {{ $grade->name }}
                    </h6>
                    <div>
                        <a href="{{ route('grades.show', $grade) }}" class="btn btn-info btn-sm me-2">
                            <i class="fas fa-eye"></i> Lihat
                        </a>
                        <a href="{{ route('grades.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-list"></i> List
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('grades.update', $grade) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Nama Kelas <span class="text-danger">*</span></label>
                            <input type="text" 
                                   name="name" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name', $grade->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" 
                                      rows="4" 
                                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $grade->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning btn-lg">
                                <i class="fas fa-save me-2"></i>Update Kelas
                            </button>
                            <a href="{{ route('grades.index') }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-times me-2"></i>Batal
                            </a>
                            <form action="{{ route('grades.destroy', $grade) }}" method="POST" class="d-inline ms-2">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-lg" 
                                        onclick="return confirm('Yakin hapus {{ $grade->name }}? Data siswa juga akan terhapus!')">
                                    <i class="fas fa-trash me-2"></i>Hapus
                                </button>
                            </form>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection