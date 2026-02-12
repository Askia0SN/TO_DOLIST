<?php

namespace App\Http\Controllers;

use App\Models\ToDo;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ToDoList extends Controller
{
    use AuthorizesRequests;
    /**
     * Affiche la liste des tâches
     */
    public function index()
    {
        $todos = Auth::user()->todos()->get();
        return view('TO-DOLIST', compact('todos'));
    }

    /**
     * Affiche le formulaire de création
     */
    public function create()
    {
        return view('todos.create');
    }

    /**
     * Stocke une nouvelle tâche
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Auth::user()->todos()->create($validated);

        return redirect()->route('todos.index')->with('success', 'Task created successfully!');
    }

    /**
     * Affiche une tâche spécifique
     */
    public function show($id)
    {
        //
    }

    /**
     * Affiche le formulaire d'édition
     */
    public function edit(ToDo $todo)
    {
        $this->authorize('update', $todo);
        return view('todos.edit', compact('todo'));
    }

    /**
     * Met à jour une tâche
     */
    public function update(Request $request, ToDo $todo)
    {
        $this->authorize('update', $todo);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'completed' => 'nullable|boolean',
        ]);

        // Si completed n'est pas envoyé, il restera false
        if (!isset($validated['completed'])) {
            $validated['completed'] = false;
        }

        $todo->update($validated);

        return redirect()->route('todos.index')->with('success', 'Task updated successfully!');
    }

    /**
     * Supprime une tâche
     */
    public function destroy(ToDo $todo)
    {
        $this->authorize('delete', $todo);
        $todo->delete();

        return redirect()->route('todos.index')->with('success', 'Task deleted successfully!');
    }
}
