@extends('layouts.app')
@section('title', 'Edit Nilai')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-edit me-2"></i>Edit Nilai
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('scores.update', $score) }}" method="POST">
                        @csrf @method('PUT')
                        
                        <div class="mb-3">
                            <label for="student_id" class="form-label">Siswa <span class="text-danger">*</span></label>
                            <select class="form-select @error('student_id') is-invalid @enderror" id="student_id" name="student_id" required>
                                <option value="">Pilih Siswa...</option>
                                @foreach(\App\Models\Student::all() as $student)
                                    <option value="{{ $student->id }}" {{ old('student_id', $score->student_id) == $student->id ? 'selected' : '' }}>{{ $student->name }} ({{ $student->nis }})</option>
                                @endforeach
                            </select>
                            @error('student_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="subject_id" class="form-label">Mata Pelajaran <span class="text-danger">*</span></label>
                                <select class="form-select @error('subject_id') is-invalid @enderror" id="subject_id" name="subject_id" required>
                                    <option value="">Pilih Mata Pelajaran...</option>
                                    @foreach(\App\Models\Subject::all() as $subject)
                                        <option value="{{ $subject->id }}" {{ old('subject_id', $score->subject_id) == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
                                    @endforeach
                                </select>
                                @error('subject_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="teacher_id" class="form-label">Guru <span class="text-danger">*</span></label>
                                <select class="form-select @error('teacher_id') is-invalid @enderror" id="teacher_id" name="teacher_id" required>
                                    <option value="">Pilih Guru...</option>
                                    @foreach(\App\Models\Teacher::all() as $teacher)
                                        <option value="{{ $teacher->id }}" {{ old('teacher_id', $score->teacher_id) == $teacher->id ? 'selected' : '' }}>{{ $teacher->name }}</option>
                                    @endforeach
                                </select>
                                @error('teacher_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="score" class="form-label">Nilai (0-100) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('score') is-invalid @enderror" id="score" name="score" value="{{ old('score', $score->score) }}" min="0" max="100" required>
                                @error('score') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="grade" class="form-label">Grade <span class="text-danger">*</span></label>
                                <select class="form-select @error('grade') is-invalid @enderror" id="grade" name="grade" required>
                                    <option value="">Pilih Grade...</option>
                                    <option value="A" {{ old('grade', $score->grade) === 'A' ? 'selected' : '' }}>A</option>
                                    <option value="B" {{ old('grade', $score->grade) === 'B' ? 'selected' : '' }}>B</option>
                                    <option value="C" {{ old('grade', $score->grade) === 'C' ? 'selected' : '' }}>C</option>
                                    <option value="D" {{ old('grade', $score->grade) === 'D' ? 'selected' : '' }}>D</option>
                                    <option value="E" {{ old('grade', $score->grade) === 'E' ? 'selected' : '' }}>E</option>
                                </select>
                                @error('grade') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $score->description) }}</textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update
                            </button>
                            <a href="{{ route('scores.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection