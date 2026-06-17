<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index(Request $request) {
        return $request->user()->todos()->latest()->get();
    }

    public function store(Request $request) {
        $todo = $request->user()->todos()->create($request->validate([
            'title'    => 'required|string|max:255',
            'priority' => 'sometimes|in:low,medium,high',
            'due_date' => 'sometimes|nullable|date'
        ]));
        return response()->json($todo, 201);
    }

    public function update(Request $request, Todo $todo) {
        $this->authorize('update', $todo);
        $todo->update($request->validate([
            'title'     => 'sometimes|string|max:255',
            'completed' => 'sometimes|boolean',
            'priority'  => 'sometimes|in:low,medium,high',
            'due_date'  => 'sometimes|nullable|date'
        ]));
        return response()->json($todo);
    }

    public function destroy(Request $request, Todo $todo) {
        $this->authorize('delete', $todo);
        $todo->delete();
        return response()->json(null, 204);
    }
}
