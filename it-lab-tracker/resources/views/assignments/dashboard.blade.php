@extends('layouts.app')

@section('title', 'Dashboard - IT Lab Tracker')

@section('content')
<div class="content-wrapper">
    <h1 class="mb-4"><i class="bi bi-speedometer2"></i> Dashboard</h1>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #667eea, #764ba2);">
                <i class="bi bi-list-task" style="font-size: 2rem;"></i>
                <h3>{{ $stats['total'] }}</h3>
                <p class="mb-0">Total Assignments</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #f093fb, #f5576c);">
                <i class="bi bi-clock-history" style="font-size: 2rem;"></i>
                <h3>{{ $stats['submitted'] }}</h3>
                <p class="mb-0">Submitted</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
                <i class="bi bi-eye" style="font-size: 2rem;"></i>
                <h3>{{ $stats['in_review'] }}</h3>
                <p class="mb-0">In Review</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #43e97b, #38f9d7);">
                <i class="bi bi-check-circle" style="font-size: 2rem;"></i>
                <h3>{{ $stats['completed'] }}</h3>
                <p class="mb-0">Completed</p>
            </div>
        </div>
    </div>

    @if($stats['late_submissions'] > 0)
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle"></i> <strong>{{ $stats['late_submissions'] }}</strong> late submission(s) detected.
    </div>
    @endif

    <!-- Charts Row -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-pie-chart"></i> Assignments by Type</h5>
                </div>
                <div class="card-body">
                    <canvas id="typeChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Top Programming Languages</h5>
                </div>
                <div class="card-body">
                    <canvas id="languageChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Assignments -->
    <div class="card mt-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0"><i class="bi bi-clock"></i> Recent Submissions</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Assignment</th>
                            <th>Course</th>
                            <th>Type</th>
                            <th>Language</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentAssignments as $assignment)
                        <tr>
                            <td><strong>{{ $assignment->assignment_title }}</strong></td>
                            <td><span class="badge bg-primary">{{ $assignment->course_code }}</span></td>
                            <td>{{ ucwords(str_replace('_', ' ', $assignment->assignment_type)) }}</td>
                            <td>
                                @if($assignment->programming_language)
                                    <span class="badge bg-secondary">{{ $