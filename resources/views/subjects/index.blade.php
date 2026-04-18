@@ -0,0 +1,83 @@
@extends('layouts.app')
@section('title', 'Data Mata Pelajaran')
@section('content')
<div class="container-fluid">
    {{-- HEADER --}}
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-book me-2"></i>Data Mata Pelajaran
        </h1>
        <a href="{{ route('subjects.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus me-2"></i>Tambah Matpel
        </a>
    </div>

    {{-- TABLE --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Mata Pelajaran ({{ $subjects->total() }} total)</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th>Kode</th>
                            <th>Nama Mata Pelajaran</th>
                            <th>Kredit</th>
                            <th>Deskripsi</th>
                            <th width="15%">Dibuat</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subjects as $no => $subject)
                        <tr>
                            <td>{{ $subjects->firstItem() + $no }}</td>
                            <td><strong>{{ $subject->code }}</strong></td>
                            <td>{{ $subject->name }}</td>
                            <td>
                                <span class="badge bg-info">
                                    {{ $subject->credits }} SKS
                                </span>
                            </td>
                            <td>{{ $subject->description ?? '-' }}</td>
                            <td>
                                <small class="text-muted">
                                    {{ $subject->created_at->format('d M Y') }}<br>
                                    {{ $subject->created_at->diffForHumans() }}
                                </small>
                            </td>
                            <td>
                                <a href="{{ route('subjects.edit', $subject) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit fa-xs me-1"></i>Edit
                                </a>
                                <form action="{{ route('subjects.destroy', $subject) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus {{ $subject->name }}?')">
                                        <i class="fas fa-trash fa-xs me-1"></i>Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Belum ada data mata pelajaran</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- PAGINATION --}}
            <div class="mt-3">
                {{ $subjects->links() }}
            </div>
        </div>
    </div>
</div>
@endsection