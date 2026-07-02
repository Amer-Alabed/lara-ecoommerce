<?php

namespace App\Http\Controllers;

use App\Models\Board;
use App\Models\Column;
use Illuminate\Http\Request;

class ColumnController extends Controller
{
    public function store(Request $request, Board $board)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        // Get the next position
        $maxPosition = Column::where('board_id', $board->id)->max('position') ?? -1;

        $column = Column::create([
            'board_id' => $board->id,
            'title' => $validated['title'],
            'position' => $maxPosition + 1,
        ]);

        if ($request->wantsJson()) {
            return response()->json($column, 201);
        }

        return back()->with('success', 'Column added successfully.');
    }

    public function update(Request $request, Column $column)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $column->update($validated);

        if ($request->wantsJson()) {
            return response()->json($column);
        }

        return back()->with('success', 'Column updated successfully.');
    }

    public function destroy(Column $column)
    {
        $column->delete();

        return back()->with('success', 'Column archived/deleted successfully.');
    }

    public function reorder(Request $request, Board $board)
    {
        $validated = $request->validate([
            'column_ids' => 'required|array',
            'column_ids.*' => 'exists:columns,id',
        ]);

        foreach ($validated['column_ids'] as $index => $id) {
            Column::where('id', $id)->where('board_id', $board->id)->update(['position' => $index]);
        }

        return response()->json(['message' => 'Columns reordered successfully.']);
    }
}
