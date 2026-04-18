@extends('layouts.app')
@section('title', 'Detail Kelas - ' . $grade->name)
@section('content')
<div class="container-fluid">
    {{-- BREADCRUMB --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('grades.index') }}">Kelas</a></li>
            <li class="breadcrumb-item active">{{ $grade->name }}</li>
        </ol>
    </nav>

    <div class="row">
        {{-- DETAIL KELAS --}}
        <div class="col-lg-8 mb-4">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Detail Kelas {{ $grade->name }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="30%"><strong>Nama Kelas:</strong></td>
                                    <td>{{ $grade->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Slug:</strong></td>
                                    <td><code>{{ $grade->slug ?? '-' }}</code></td>
                                </tr>
                                <tr>
                                    <td><strong>Deskripsi:</strong></td>
                                    <td>{{ $grade->description ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Jumlah Siswa:</strong></td>
                                    <td>
                                        <span class="badge bg-primary fs-6">{{ $grade->students_count }}</span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="40%"><strong>Dibuat:</strong></td>
                                    <td>{{ $grade->created_at->format('d M Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Diupdate:</strong></td>
                                    <td>{{ $grade->updated_at->format('d M Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>ID:</strong></td>
                                    <td><code>#{{ $grade->id }}</code></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <div class="mt-4 pt-3 border-top">
                        <a href="{{ route('grades.edit', $grade) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit Kelas
                        </a>
                        <a href="{{ route('grades.index') }}" class="btn btn-secondary">
                            <i class="fas fa-list"></i> Kembali ke List
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- DAFTAR SISWA --}}
        <div class="col-lg-4 mb-4">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-users me-2"></i>
                        Siswa Kelas {{ $grade->name }}
                    </h6>
                </div>
                <div class="card-body">
                    @if($grade->students->count() > 0)
                        <ul class="list-group list-group-flush">
                            @foreach($grade->students->take(10) as $student)
                            <li class="list-group-item px-0 border-0 py-2">
                                <div class="d-flex align-items-center">
                                    <div class="avatar me-3">
                                        <i class="fas fa-user-circle text-primary fs-3"></i>
                                    </div>
                                    <div>
                                        <strong>{{ $student->name }}</strong><br>
                                        <small class="text-muted">{{ $student->nis }}</small>
                                    </div>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                        @if($grade->students->count() > 10)
                        <small class="text-muted">+{{ $grade->students->count() - 10 }} siswa lainnya</small>
                        @endif
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-users-slash fa-3x mb-3 opacity-50"></i>
                            <p>Belum ada siswa di kelas ini</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection