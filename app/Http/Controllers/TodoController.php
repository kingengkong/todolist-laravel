<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    /**
     * Display todo list (search + grouping)
     */
    public function index(Request $request)
    {
    $search = $request->search;
    $filter = $request->filter ?? 'all';

    $todos = Todo::query();

    // FILTER STATUS
    if ($filter === 'pending') {
        $todos->where('is_completed', false);
    } elseif ($filter === 'completed') {
        $todos->where('is_completed', true);
    }

    // SEARCH
    if ($search) {
        $todos->where('title', 'like', "%$search%");
    }

    $todos = $todos->latest()->paginate(5)->withQueryString();

    return view('todos.index', compact('todos', 'search', 'filter'));
    }

    /**
     * Store new todo
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Todo::create($validated);

        return redirect()->back()
            ->with('success', 'Todo berhasil ditambahkan');
    }

    /**
     * Show edit page
     */
    public function edit(Todo $todo)
    {
        return view('todos.edit', compact('todo'));
    }

    /**
     * Update todo
     */
    public function update(Request $request, Todo $todo)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $todo->update($validated);

        return redirect()->route('todos.index')
            ->with('success', 'Todo berhasil diperbarui');
    }

    /**
     * Delete todo
     */
    public function destroy(Todo $todo)
    {
        $todo->delete();

        return redirect()->back()
            ->with('success', 'Todo berhasil dihapus');
    }

    /**
     * Toggle completed status
     */
    public function toggle(Todo $todo)
    {
    $todo->update([
        'is_completed' => !$todo->is_completed
    ]);

    return response()->json([
        'success' => true,
        'is_completed' => $todo->is_completed
    ]);
    }
}