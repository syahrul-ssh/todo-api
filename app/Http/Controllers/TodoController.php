<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use App\Exports\TodosExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class TodoController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'assignee' => 'nullable|string',
            'due_date' => 'required|date|after_or_equal:today',
            'time_tracked' => 'nullable|numeric',
            'status' => 'nullable|in:pending,open,in_progress,completed',
            'priority' => 'required|in:low,medium,high',
        ]);

        $todo = Todo::create($validated);

        return response()->json($todo, 201);
    }

    public function index(Request $request)
    {
        $query = Todo::query();

        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        if ($request->filled('assignee')) {
            $query->whereIn('assignee', explode(',', $request->assignee));
        }

        if ($request->filled('status')) {
            $query->whereIn('status', explode(',', $request->status));
        }

        if ($request->filled('priority')) {
            $query->whereIn('priority', explode(',', $request->priority));
        }

        if ($request->filled('start') && $request->filled('end')) {
            $query->whereBetween('due_date', [$request->start, $request->end]);
        }

        if ($request->filled('min') && $request->filled('max')) {
            $query->whereBetween('time_tracked', [$request->min, $request->max]);
        }

        $todos = $query->get();

        return response()->json($todos);
    }

    public function export(Request $request)
    {
        $query = Todo::query();

        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        if ($request->filled('assignee')) {
            $query->whereIn('assignee', explode(',', $request->assignee));
        }

        if ($request->filled('status')) {
            $query->whereIn('status', explode(',', $request->status));
        }

        if ($request->filled('priority')) {
            $query->whereIn('priority', explode(',', $request->priority));
        }

        if ($request->filled('start') && $request->filled('end')) {
            $query->whereBetween('due_date', [$request->start, $request->end]);
        }

        if ($request->filled('min') && $request->filled('max')) {
            $query->whereBetween('time_tracked', [$request->min, $request->max]);
        }

        $todos = $query->get();

        return Excel::download(new TodosExport($todos), 'todos.xlsx');
    }

    public function chart(Request $request)
    {
        if ($request->type === 'status') {
            return Todo::select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->get();
        }

        if ($request->type === 'priority') {
            return Todo::select('priority', DB::raw('count(*) as total'))
                ->groupBy('priority')
                ->get();
        }

        if ($request->type === 'assignee') {
            return Todo::select(
                'assignee',
                DB::raw('count(*) as total_todos'),
                DB::raw("sum(case when status = 'pending' then 1 else 0 end) as total_pending_todos"),
                DB::raw("sum(case when status = 'completed' then time_tracked else 0 end) as total_timetracked_completed_todos")
            )
            ->whereNotNull('assignee')
            ->groupBy('assignee')
            ->get();
        }

        return response()->json(['error' => 'Invalid type'], 400);
    }
}
