@@ -0,0 +1,79 @@
@extends('layouts.app')
@section('title', 'Data Siswa')
@section('content')
<div class="container-fluid">
    {{-- HEADER --}}
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-user-graduate me-2"></i>Data Siswa
        </h1>
        <a href="{{ route('students.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus me-2"></i>Tambah Siswa
        </a>
    </div>

    {{-- TABLE --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Siswa ({{ $students->total() }} total)</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th>Jenis Kelamin</th>
                            <th>Kelas</th>
                            <th width="15%">Dibuat</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $no => $student)
                        <tr>
                            <td>{{ $students->firstItem() + $no }}</td>
                            <td><strong>{{ $student->nis }}</strong></td>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                            <td>{{ $student->grade?->name ?? '-' }}</td>
                            <td>
                                <small class="text-muted">
                                    {{ $student->created_at->format('d M Y') }}<br>
                                    {{ $student->created_at->diffForHumans() }}
                                </small>
                            </td>
                            <td>
                                <a href="{{ route('students.edit', $student) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit fa-xs me-1"></i>Edit
                                </a>
                                <form action="{{ route('students.destroy', $student) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus {{ $student->name }}?')">
                                        <i class="fas fa-trash fa-xs me-1"></i>Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Belum ada data siswa</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- PAGINATION --}}
            <div class="mt-3">
                {{ $students->links() }}
            </div>
        </div>
    </div>
</div>
@endsection