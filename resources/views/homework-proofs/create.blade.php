@extends('layouts.app')

@section('title', 'Upload Homework Proof')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-cloud-upload"></i> Upload Homework Proof</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('homework-proofs.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="student_name" class="form-label">Student Name *</label>
                        <input type="text" class="form-control @error('student_name') is-invalid @enderror" 
                               id="student_name" name="student_name" value="{{ old('student_name') }}" required>
                        @error('student_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="subject" class="form-label">Subject *</label>
                        <input type="text" class="form-control @error('subject') is-invalid @enderror" 
                               id="subject" name="subject" value="{{ old('subject') }}" 
                               placeholder="e.g., Mathematics, English, Science" required>
                        @error('subject')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="homework_date" class="form-label">Homework Date *</label>
                        <input type="date" class="form-control @error('homework_date') is-invalid @enderror" 
                               id="homework_date" name="homework_date" value="{{ old('homework_date', date('Y-m-d')) }}" required>
                        @error('homework_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description (Optional)</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="3" 
                                  placeholder="Add any notes about this homework...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="file" class="form-label">Upload File (Image/PDF/Document) *</label>
                        <input type="file" class="form-control @error('file') is-invalid @enderror" 
                               id="file" name="file" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx" required>
                        <div class="form-text">Accepted formats: JPG, PNG, PDF, DOC, DOCX (Max: 10MB)</div>
                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('homework-proofs.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-upload"></i> Upload Proof
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection