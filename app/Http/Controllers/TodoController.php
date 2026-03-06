<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index()
    {
        $todos = Todo::orderBy('created_at', 'desc')->get();
        return view('todos.index', compact('todos'));
    }
    
    public function create()
    {
        return view('todos.create');
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);
        
        Todo::create($validated);
        return redirect()->route('todos.index')->with('success', 'Todo created!');
    }
    
    public function edit($id)
    {
        $todo = Todo::findOrFail($id);
        return view('todos.edit', compact('todo'));
    }
    
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);
        
        $todo = Todo::findOrFail($id);
        $todo->update($validated);
        return redirect()->route('todos.index')->with('success', 'Todo updated!');
    }
    
    public function destroy($id)
    {
        Todo::findOrFail($id)->delete();
        return redirect()->route('todos.index')->with('success', 'Todo deleted!');
    }
}