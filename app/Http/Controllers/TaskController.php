<?php

namespace App\Http\Controllers;

use App\Models\Column;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function store(Request $request, Column $column)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'nullable|string|in:low,medium,high',
            'due_date' => 'nullable|date',
        ]);

        $maxPosition = Task::where('column_id', $column->id)->max('position') ?? -1;

        $task = Task::create([
            'column_id' => $column->id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'priority' => $validated['priority'] ?? 'medium',
            'due_date' => $validated['due_date'] ?? null,
            'position' => $maxPosition + 1,
        ]);

        if ($request->wantsJson()) {
            return response()->json($task, 201);
        }

        return back()->with('success', 'Task created successfully.');
    }

    public function show(Task $task)
    {
        // Load comments with task details
        $task->load('comments');
        
        return response()->json($task);
    }

    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'nullable|string|in:low,medium,high',
            'due_date' => 'nullable|date',
        ]);

        $task->update($validated);

        if ($request->wantsJson()) {
            return response()->json($task);
        }

        return back()->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return back()->with('success', 'Task deleted successfully.');
    }

    public function move(Request $request, Task $task)
    {
        $validated = $request->validate([
            'column_id' => 'required|exists:columns,id',
            'task_ids' => 'required|array',
            'task_ids.*' => 'exists:tasks,id',
        ]);

        $columnId = $validated['column_id'];

        // Update the tasks in the target column to match the new order and column association
        foreach ($validated['task_ids'] as $position => $id) {
            Task::where('id', $id)->update([
                'column_id' => $columnId,
                'position' => $position,
            ]);
        }

        return response()->json(['message' => 'Task moved and positions updated successfully.']);
    }
}
