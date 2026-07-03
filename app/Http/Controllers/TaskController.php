<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::all();
        return view('tasks.all', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'due_date' => ['required', 'date'],
            'status' => ['required'],
            'responsible' => ['nullable', 'string', 'max:255'],
        ]);

        Task::create([
            'name' => $data['name'],
            'description' => $data['description'],
            'due_date' => $data['due_date'],
            'status' => (bool) $data['status'],
            'responsible' => $data['responsible'] ?? null,
        ]);

        return redirect('/tasks');
    }
}


