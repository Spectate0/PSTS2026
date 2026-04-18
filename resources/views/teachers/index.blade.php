@@ -0,0 +1,89 @@
@extends('layouts.app')
@section('title', 'Data Guru')
@section('content')
<div class="container-fluid">
    {{-- HEADER --}}
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-chalkboard-teacher me-2"></i>Data Guru
        </h1>
        <a href="{{ route('teachers.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus me-2"></i>Tambah Guru
        </a>
    </div>

    {{-- TABLE --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Guru ({{ $teachers->total() }} total)</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th>NIP</th>
                            <th>Nama</th>
                            <th>Jenis Kelamin</th>
                            <th>Kelas</th>
                            <th>Mata Pelajaran</th>
                            <th width="15%">Dibuat</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($teachers as $no => $teacher)
                        <tr>
                            <td>{{ $teachers->firstItem() + $no }}</td>
                            <td><strong>{{ $teacher->nip }}</strong></td>
                            <td>{{ $teacher->name }}</td>
                            <td>{{ $teacher->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                            <td>
                                <span class="badge bg-primary">
                                    {{ $teacher->grades_count }} kelas
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ $teacher->subjects_count }} matpel
                                </span>
                            </td>
                            <td>
                                <small class="text-muted">
                                    {{ $teacher->created_at->format('d M Y') }}<br>
                                    {{ $teacher->created_at->diffForHumans() }}
                                </small>
                            </td>
                            <td>
                                <a href="{{ route('teachers.edit', $teacher) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit fa-xs me-1"></i>Edit
                                </a>
                                <form action="{{ route('teachers.destroy', $teacher) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus {{ $teacher->name }}?')">
                                        <i class="fas fa-trash fa-xs me-1"></i>Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Belum ada data guru</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- PAGINATION --}}
            <div class="mt-3">
                {{ $teachers->links() }}
            </div>
        </div>
    </div>
</div>
@endsection