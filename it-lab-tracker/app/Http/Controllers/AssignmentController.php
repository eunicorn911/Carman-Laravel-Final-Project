<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Assignment::with(['files', 'comments'])->orderBy('submission_date', 'desc');

        // Filters
        if ($request->filled('course_code')) {
            $query->where('course_code', $request->course_code);
        }

        if ($request->filled('assignment_type')) {
            $query->where('assignment_type', $request->assignment_type);
        }

        if ($request->filled('programming_language')) {
            $query->where('programming_language', $request->programming_language);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('student_name')) {
            $query->where('student_name', 'like', '%' . $request->student_name . '%');
        }

        $assignments = $query->paginate(12);

        // Get filter options
        $courseCodes = Assignment::distinct()->pluck('course_code')->sort();
        $languages = Assignment::whereNotNull('programming_language')->distinct()->pluck('programming_language')->sort();

        return view('assignments.index', compact('assignments', 'courseCodes', 'languages'));
    }

    public function create()
    {
        return view('assignments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_name' => 'required|string|max:255',
            'student_id' => 'nullable|string|max:50',
            'course_code' => 'required|string|max:50',
            'course_name' => 'required|string|max:255',
            'assignment_title' => 'required|string|max:255',
            'assignment_type' => 'required|in:lab_report,coding_project,documentation,practical_exam,group_project,research',
            'description' => 'nullable|string|max:2000',
            'programming_language' => 'nullable|string|max:50',
            'technologies' => 'nullable|array',
            'submission_date' => 'required|date',
            'due_date' => 'nullable|date',
            'code_snippet' => 'nullable|string|max:5000',
            'github_link' => 'nullable|url|max:500',
            'files.*' => 'required|file|max:20480', // 20MB per file
        ]);

        // Create assignment
        $assignment = Assignment::create($validated);

        // Handle multiple file uploads
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('assignments', $filename, 'public');
                
                $extension = $file->getClientOriginalExtension();
                
                // Determine file type
                $codeExtensions = ['php', 'py', 'java', 'js', 'cpp', 'c', 'cs', 'html', 'css', 'sql', 'rb', 'go'];
                $documentExtensions = ['pdf', 'doc', 'docx', 'txt', 'md'];
                $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg'];
                $archiveExtensions = ['zip', 'rar', '7z', 'tar', 'gz'];
                
                if (in_array($extension, $codeExtensions)) {
                    $fileType = 'code';
                } elseif (in_array($extension, $documentExtensions)) {
                    $fileType = 'document';
                } elseif (in_array($extension, $imageExtensions)) {
                    $fileType = 'image';
                } elseif (in_array($extension, $archiveExtensions)) {
                    $fileType = 'archive';
                } else {
                    $fileType = 'other';
                }

                AssignmentFile::create([
                    'assignment_id' => $assignment->id,
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_type' => $fileType,
                    'file_extension' => $extension,
                    'file_size' => $file->getSize(),
                ]);
            }
        }

        return redirect()->route('assignments.index')
            ->with('success', 'Assignment submitted successfully!');
    }

    public function show(Assignment $assignment)
    {
        $assignment->load(['files', 'comments']);
        return view('assignments.show', compact('assignment'));
    }

    public function updateStatus(Request $request, Assignment $assignment)
    {
        $request->validate([
            'status' => 'required|in:submitted,in_review,completed,needs_revision',
        ]);

        $assignment->update(['status' => $request->status]);

        return back()->with('success', 'Status updated successfully!');
    }

    public function updateRating(Request $request, Assignment $assignment)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $assignment->update(['rating' => $request->rating]);

        return back()->with('success', 'Rating updated successfully!');
    }

    public function destroy(Assignment $assignment)
    {
        // Delete all files
        foreach ($assignment->files as $file) {
            if (Storage::disk('public')->exists($file->file_path)) {
                Storage::disk('public')->delete($file->file_path);
            }
        }

        $assignment->delete();

        return redirect()->route('assignments.index')
            ->with('success', 'Assignment deleted successfully!');
    }

    public function dashboard()
    {
        $stats = [
            'total' => Assignment::count(),
            'submitted' => Assignment::where('status', 'submitted')->count(),
            'in_review' => Assignment::where('status', 'in_review')->count(),
            'completed' => Assignment::where('status', 'completed')->count(),
            'late_submissions' => Assignment::whereNotNull('due_date')
                ->whereColumn('submission_date', '>', 'due_date')->count(),
        ];

        $recentAssignments = Assignment::with('files')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $assignmentsByType = Assignment::selectRaw('assignment_type, COUNT(*) as count')
            ->groupBy('assignment_type')
            ->get();

        $assignmentsByLanguage = Assignment::whereNotNull('programming_language')
            ->selectRaw('programming_language, COUNT(*) as count')
            ->groupBy('programming_language')
            ->orderBy('count', 'desc')
            ->limit(10)
            ->get();

        return view('assignments.dashboard', compact('stats', 'recentAssignments', 'assignmentsByType', 'assignmentsByLanguage'));
    }
}