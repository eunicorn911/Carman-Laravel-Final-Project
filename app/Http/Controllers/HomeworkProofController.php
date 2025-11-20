<?php

namespace App\Http\Controllers;

use App\Models\HomeworkProof;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomeworkProofController extends Controller
{
    public function index(Request $request)
    {
        $query = HomeworkProof::query()->orderBy('homework_date', 'desc');

        // Filter by subject
        if ($request->filled('subject')) {
            $query->where('subject', $request->subject);
        }

        // Filter by student name
        if ($request->filled('student_name')) {
            $query->where('student_name', 'like', '%' . $request->student_name . '%');
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('homework_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('homework_date', '<=', $request->date_to);
        }

        $proofs = $query->paginate(12);
        $subjects = HomeworkProof::distinct()->pluck('subject')->sort();

        return view('homework-proofs.index', compact('proofs', 'subjects'));
    }

    public function create()
    {
        return view('homework-proofs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_name' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'homework_date' => 'required|date',
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:10240', // 10MB max
        ]);

        $file = $request->file('file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('homework-proofs', $filename, 'public');

        // Determine file type
        $extension = $file->getClientOriginalExtension();
        $fileType = in_array($extension, ['jpg', 'jpeg', 'png']) ? 'image' : 
                   ($extension === 'pdf' ? 'pdf' : 'document');

        HomeworkProof::create([
            'student_name' => $validated['student_name'],
            'subject' => $validated['subject'],
            'description' => $validated['description'],
            'homework_date' => $validated['homework_date'],
            'file_path' => $path,
            'file_type' => $fileType,
        ]);

        return redirect()->route('homework-proofs.index')
            ->with('success', 'Homework proof uploaded successfully!');
    }

    public function show(HomeworkProof $homeworkProof)
    {
        return view('homework-proofs.show', compact('homeworkProof'));
    }

    public function destroy(HomeworkProof $homeworkProof)
    {
        // Delete the file from storage
        if (Storage::disk('public')->exists($homeworkProof->file_path)) {
            Storage::disk('public')->delete($homeworkProof->file_path);
        }

        $homeworkProof->delete();

        return redirect()->route('homework-proofs.index')
            ->with('success', 'Homework proof deleted successfully!');
    }
}