<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskNote;
use App\Models\Setting;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TaskController extends Controller
{
    public function index(?int $taskId = null)
    {
        $tasks = Task::orderBy('created_at', 'desc')->get();

        $colors = [
            'normal' => Setting::get('color_normal', 'bg-blue-300'),
            'high' => Setting::get('color_high', 'bg-orange-300'),
            'urgent' => Setting::get('color_urgent', 'bg-red-400'),
        ];


        return Inertia::render('Tasks/Index', [
            'tasks' => $tasks,
            'colors' => $colors,
            'selectedTask' => null,
        ]);
    }

    public function get(?int $taskId = null) {
        $selectedTask = $taskId
            ? Task::with(['notes' => fn($q) => $q->orderBy('created_at', 'desc')])->find($taskId)
            : null;

        return Inertia::render('Tasks/Index', [
            'tasks' => [],
            'colors' => [],
            'selectedTask' => $selectedTask,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:normal,high,urgent',
            'notes' => 'nullable|array',
            'notes.*' => 'required|string',
        ]);

        $task = Task::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'priority' => $validated['priority'],
        ]);

        if (!empty($validated['notes'])) {
            foreach ($validated['notes'] as $noteContent) {
                $task->notes()->create(['content' => $noteContent]);
            }
        }

        return redirect()->route('tasks.index');
    }

    public function storeNote(Request $request, Task $task)
    {
        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        $task->notes()->create($validated);

        return redirect()->route('tasks.show', $task->id);
    }

    public function destroyNote(Task $task, TaskNote $note)
    {
        if ($note->task_id !== $task->id) {
            abort(404);
        }

        $note->delete();

        return redirect()->route('tasks.show', $task->id);
    }
}
