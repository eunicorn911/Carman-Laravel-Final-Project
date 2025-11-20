@extends('layouts.app')

@section('title', 'All Homework Proofs')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-collection"></i> Homework Proofs</h1>
    <a href="{{ route('homework-proofs.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Upload New Proof
    </a>
</div>

<!-- Filter Form -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('homework-proofs.index') }}">
            <div class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="student_name" class="form-control" 
                           placeholder="Student Name" value="{{ request('student_name') }}">
                </div>
                <div class="col-md-3">
                    <select name="subject" class="form-select">
                        <option value="">All Subjects</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject }}" {{ request('subject') == $subject ? 'selected' : '' }}>
                                {{ $subject }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" name="date_from" class="form-control" 
                           placeholder="From" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-2">
                    <input type="date" name="date_to" class="form-control" 
                           placeholder="To" value="{{ request('date_to') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-secondary w-100">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Proofs Grid -->
@if($proofs->count() > 0)
    <div class="row g-4">
        @foreach($proofs as $proof)
            <div class="col-md-4">
                <div class="card h-100">
                    <a href="{{ route('homework-proofs.show', $proof) }}" class="text-decoration-none">
                        @if($proof->file_type === 'image')
                            <img src="{{ $proof->file_url }}" class="proof-image" alt="Homework proof">
                        @else
                            <div class="d-flex justify-content-center align-items-center" style="height: 200px; background: #f0f0f0;">
                                <i class="bi bi-file-earmark-{{ $proof->file_type === 'pdf' ? 'pdf' : 'text' }} file-icon"></i>
                            </div>
                        @endif
                    </a>
                    <div class="card-body">
                        <h5 class="card-title">{{ $proof->student_name }}</h5>
                        <p class="card-text">
                            <span class="badge bg-primary">{{ $proof->subject }}</span>
                        </p>
                        <p class="card-text text-muted small">
                            <i class="bi bi-calendar"></i> {{ $proof->homework_date->format('M d, Y') }}
                        </p>
                        @if($proof->description)
                            <p class="card-text">{{ Str::limit($proof->description, 80) }}</p>
                        @endif
                    </div>
                    <div class="card-footer bg-transparent">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('homework-proofs.show', $proof) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i> View
                            </a>
                            <form action="{{ route('homework-proofs.destroy', $proof) }}" method="POST" 
                                  onsubmit="return confirm('Are you sure you want to delete this proof?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $proofs->links() }}
    </div>
@else
    <div class="alert alert-info text-center">
        <i class="bi bi-info-circle"></i> No homework proofs found. 
        <a href="{{ route('homework-proofs.create') }}">Upload your first proof!</a>
    </div>
@endif
@endsection