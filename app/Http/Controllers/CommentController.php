<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Task;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Task $task)
    {
        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        $comment = Comment::create([
            'task_id' => $task->id,
            'content' => $validated['content'],
        ]);

        if ($request->wantsJson()) {
            return response()->json($comment, 201);
        }

        return back()->with('success', 'Comment added successfully.');
    }

    public function destroy(Comment $comment)
    {
        $comment->delete();

        if (request()->wantsJson()) {
            return response()->json(['message' => 'Comment deleted successfully.']);
        }

        return back()->with('success', 'Comment deleted.');
    }
}
