<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::all();
        return view('tasks.index', compact('tasks'));
    }
    public function store(Request $request)
    {
        $request->validate(['content' => 'required']);

        Task::create([
            'content' => $request->input('content'), 
            'is_completed' => false
        ]);

        return redirect()->back();
    }

    public function update($id)
    {
        $task = Task::find($id);
        $task->is_completed = true;
        $task->save();

        return redirect()->back();
    }


    public function destroy($id)
    {
        $task = Task::find($id);
        $task->delete();

        return redirect()->back();
    }
}
