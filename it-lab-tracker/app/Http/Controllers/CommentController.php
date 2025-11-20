<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Assignment $assignment)
    {
        $validated = $request->validate([
            'commenter_name' => 'required|string|max:255',
            'comment' => 'required|string|max:1000',
            'type' => 'required|in:feedback,question,suggestion',
        ]);

        $assignment->comments()->create($validated);

        return back()->with('success', 'Comment added successfully!');
    }

    public function destroy(Comment $comment)
    {
        $comment->delete();
        return back()->with('success', 'Comment deleted successfully!');
    }
}