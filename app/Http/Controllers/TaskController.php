<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Task::query();

        if ($request->has('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->has('date')) {
            $query->where('completed_date', $request->input('date'));
        }

        if ($request->input('status') === 'pending') {
            $query->orderBy('order_index');
        } else {
            $query->orderBy('completed_at');
        }

        return response()->json($query->get());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'nullable|integer|exists:categories,id',
        ]);

        $maxOrder = Task::where('status', 'pending')->max('order_index') ?? -1;

        $task = Task::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'status' => 'pending',
            'order_index' => $maxOrder + 1,
            'category_id' => $validated['category_id'] ?? null,
        ]);

        return response()->json($task, 201);
    }

    public function complete(Task $task): JsonResponse
    {
        $task->update([
            'status' => 'done',
            'completed_date' => now()->toDateString(),
            'completed_at' => now(),
        ]);

        return response()->json($task);
    }

    public function undo(Task $task): JsonResponse
    {
        $maxOrder = Task::where('status', 'pending')->max('order_index') ?? -1;

        $task->update([
            'status' => 'pending',
            'completed_date' => null,
            'completed_at' => null,
            'order_index' => $maxOrder + 1,
        ]);

        return response()->json($task);
    }

    public function destroy(Task $task): JsonResponse
    {
        $task->delete();

        return response()->json(null, 204);
    }

    public function reorder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tasks' => 'required|array',
            'tasks.*.id' => 'required|integer|exists:tasks,id',
            'tasks.*.order_index' => 'required|integer',
        ]);

        foreach ($validated['tasks'] as $item) {
            Task::where('id', $item['id'])->update(['order_index' => $item['order_index']]);
        }

        return response()->json(['message' => 'Order updated']);
    }

    public function search(Request $request): JsonResponse
    {
        $request->validate([
            'q' => 'required|string|min:1',
        ]);

        $query = $request->input('q');

        $tasks = Task::where('status', 'done')
            ->where(function ($q) use ($query) {
                $q->where('title', 'ilike', "%{$query}%")
                  ->orWhere('description', 'ilike', "%{$query}%");
            })
            ->orderByDesc('completed_at')
            ->get();

        return response()->json($tasks);
    }

    public function completedDates(): JsonResponse
    {
        $dates = Task::where('status', 'done')
            ->whereNotNull('completed_date')
            ->selectRaw('DISTINCT TO_CHAR(completed_date, \'YYYY-MM-DD\') as date')
            ->pluck('date');

        return response()->json($dates);
    }
}
