@extends('layouts.app')
@section('title', 'Data Kelas')
@section('content')
<div class="container-fluid">
    {{-- HEADER --}}
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-chalkboard me-2"></i>Data Kelas
        </h1>
        <a href="{{ route('grades.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus me-2"></i>Tambah Kelas
        </a>
    </div>

    {{-- TABLE --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Kelas ({{ $grades->total() }} total)</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th>Nama Kelas</th>
                            <th>Deskripsi</th>
                            <th>Jumlah Siswa</th>
                            <th width="15%">Dibuat</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($grades as $no => $grade)
                        <tr>
                            <td>{{ $grades->firstItem() + $no }}</td>
                            <td>
                                <strong>{{ $grade->name }}</strong>
                                @if($grade->slug)
                                <br><small class="text-muted">Slug: {{ $grade->slug }}</small>
                                @endif
                            </td>
                            <td>
                                {{ $grade->description ?? '-' }}
                            </td>
                            <td>
                                <span class="badge bg-primary">
                                    {{ $grade->students_count }} siswa
                                </span>
                            </td>
                            <td>
                                <small class="text-muted">
                                    {{ $grade->created_at->format('d M Y') }}<br>
                                    {{ $grade->created_at->diffForHumans() }}
                                </small>
                            </td>
                            <td>
                                <a href="{{ route('grades.show', $grade) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye fa-xs me-1"></i>Lihat
                                </a>
                                <a href="{{ route('grades.edit', $grade) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit fa-xs me-1"></i>Edit
                                </a>
                                <form action="{{ route('grades.destroy', $grade) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus {{ $grade->name }}?')">
                                        <i class="fas fa-trash fa-xs me-1"></i>Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Belum ada data kelas</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- PAGINATION --}}
            <div class="mt-3">
                {{ $grades->links() }}
            </div>
        </div>
    </div>
</div>
@endsection