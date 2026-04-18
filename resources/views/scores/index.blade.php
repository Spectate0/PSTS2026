@extends('layouts.app')
@section('title', 'Data Nilai')
@section('content')
<div class="container-fluid">
    {{-- HEADER --}}
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-clipboard-list me-2"></i>Data Nilai
        </h1>
        <a href="{{ route('scores.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus me-2"></i>Tambah Nilai
        </a>
    </div>

    {{-- TABLE --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Nilai ({{ $scores->total() }} total)</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th>Siswa</th>
                            <th>Mata Pelajaran</th>
                            <th>Guru</th>
                            <th>Nilai</th>
                            <th>Grade</th>
                            <th width="15%">Dibuat</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($scores as $no => $score)
                        <tr>
                            <td>{{ $scores->firstItem() + $no }}</td>
                            <td>{{ $score->student?->name ?? '-' }}</td>
                            <td>{{ $score->subject?->name ?? '-' }}</td>
                            <td>{{ $score->teacher?->name ?? '-' }}</td>
                            <td>
                                <strong class="text-primary">{{ $score->score }}</strong>
                            </td>
                            <td>
                                <span class="badge 
                                    @if($score->grade === 'A') bg-success
                                    @elseif($score->grade === 'B') bg-info
                                    @elseif($score->grade === 'C') bg-warning
                                    @else bg-danger
                                    @endif">
                                    {{ $score->grade ?? '-' }}
                                </span>
                            </td>
                            <td>
                                <small class="text-muted">
                                    {{ $score->created_at->format('d M Y') }}<br>
                                    {{ $score->created_at->diffForHumans() }}
                                </small>
                            </td>
                            <td>
                                <a href="{{ route('scores.edit', $score) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit fa-xs me-1"></i>Edit
                                </a>
                                <form action="{{ route('scores.destroy', $score) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus nilai ini?')">
                                        <i class="fas fa-trash fa-xs me-1"></i>Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Belum ada data nilai</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- PAGINATION --}}
            <div class="mt-3">
                {{ $scores->links() }}
            </div>
        </div>
    </div>
</div>
@endsection