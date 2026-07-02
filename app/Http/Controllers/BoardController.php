<?php

namespace App\Http\Controllers;

use App\Models\Board;
use Illuminate\Http\Request;

class BoardController extends Controller
{
    public function index()
    {
        $boards = Board::latest()->get();
        return view('boards.index', compact('boards'));
    }

    public function show(Board $board)
    {
        // Load columns with ordered tasks and their comments count
        $board->load(['columns.tasks' => function ($query) {
            $query->orderBy('position');
        }, 'columns.tasks.comments']);

        return view('boards.show', compact('board'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $board = Board::create($validated);

        return redirect()->route('boards.show', $board)->with('success', 'Board created successfully.');
    }

    public function destroy(Board $board)
    {
        $board->delete();
        return redirect()->route('boards.index')->with('success', 'Board deleted successfully.');
    }
}
