@extends('layouts.app')

@section('title', 'View Homework Proof')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="bi bi-eye"></i> Homework Proof Details</h4>
                <a href="{{ route('homework-proofs.index') }}" class="btn btn-light btn-sm">
                    <i class="bi bi-arrow-left"></i> Back to List
                </a>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-7">
                        @if($homeworkProof->file_type === 'image')
                            <img src="{{ $homeworkProof->file_url }}" class="img-fluid rounded" alt="Homework proof">
                        @elseif($homeworkProof->file_type === 'pdf')
                            <div class="text-center p-5 bg-light rounded">
                                <i class="bi bi-file-earmark-pdf" style="font-size: 120px; color: #dc3545;"></i>
                                <p class="mt-3">PDF Document</p>
                                <a href="{{ $homeworkProof->file_url }}" target="_blank" class="btn btn-primary">
                                    <i class="bi bi-download"></i> Download PDF
                                </a>
                            </div>
                        @else
                            <div class="text-center p-5 bg-light rounded">
                                <i class="bi bi-file-earmark-text" style="font-size: 120px; color: #0d6efd;"></i>
                                <p class="mt-3">Document File</p>
                                <a href="{{ $homeworkProof->file_url }}" target="_blank" class="btn btn-primary">
                                    <i class="bi bi-download"></i> Download File
                                </a>
                            </div>
                        @endif
                    </div>

                    <div class="col-md-5">
                        <h3>{{ $homeworkProof->student_name }}</h3>
                        <hr>

                        <div class="mb-3">
                            <strong><i class="bi bi-book"></i> Subject:</strong>
                            <span class="badge bg-primary ms-2">{{ $homeworkProof->subject }}</span>
                        </div>

                        <div class="mb-3">
                            <strong><i class="bi bi-calendar"></i> Date:</strong>
                            <span class="ms-2">{{ $homeworkProof->homework_date->format('F d, Y') }}</span>
                        </div>

                        <div class="mb-3">
                            <strong><i class="bi bi-clock"></i> Uploaded:</strong>
                            <span class="ms-2">{{ $homeworkProof->created_at->diffForHumans() }}</span>
                        </div>

                        <div class="mb-3">
                            <strong><i class="bi bi-file-earmark"></i> File Size:</strong>
                            <span class="ms-2">{{ $homeworkProof->formatted_file_size }}</span>
                        </div>

                        @if($homeworkProof->description)
                            <div class="mb-3">
                                <strong><i class="bi bi-card-text"></i> Description:</strong>
                                <p class="mt-2">{{ $homeworkProof->description }}</p>
                            </div>
                        @endif

                        <hr>

                        <div class="d-grid gap-2">
                            <a href="{{ $homeworkProof->file_url }}" download class="btn btn-success">
                                <i class="bi bi-download"></i> Download File
                            </a>
                            <form action="{{ route('homework-proofs.destroy', $homeworkProof) }}" method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this proof?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100">
                                    <i class="bi bi-trash"></i> Delete Proof
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection