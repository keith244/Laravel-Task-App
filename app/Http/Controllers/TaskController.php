<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Task;

class TaskController extends Controller
{
    public function index(){
        $tasks = Task::all();
        return view('index',compact('tasks'));
    }

    public function create(){
        return view('create');
    }

    public function store(Request $request){

        $messages = [
            'title.required' => 'The task title is required.',
            'content.required' => 'Please provide task content.',
            'priority.required' => 'Select a priority level.',
            'due_date.required' => 'Due date is required.',
            'due_date.after_or_equal' => 'Due date cannot be in the past.'
        ];
        
        $request->validate([
            'title'=>'required',
            'content'=>'required',
            'priority'=>'required',
            'due_date'=>'required|date|after_or_equal:today'
        ]);

        $task = new Task();

        $task->title=$request->title;
        $task->content=$request->content;
        $task->priority=$request->priority;
        $task->due_date=$request->due_date;
        $task->save();

        return redirect()->route('index')->with('success', 'Task created successfully!');

    }

    public function edit(Task $task){
        return view('edit',compact('task'));
    }

    public function update(Request $request, Task $task){
        $messages = [
            'title.required' => 'The task title is required.',
            'content.required' => 'Please provide task content.',
            'priority.required' => 'Select a priority level.',
            'due_date.required' => 'Due date is required.',
            'due_date.after_or_equal' => 'Due date cannot be in the past.'
        ];

        $request->validate([
            'title'=>'required',
            'content'=>'required',
            'priority'=>'required',
            'due_date'=>'required|date|after_or_equal:today'
        ]);

        $task->update($request->only('title', 'content', 'priority', 'due_date'));

        // $task->title=$request->title;
        // $task->content=$request->content;
        // $task->priority=$request->priority;
        // $task->due_date=$request->due_date;
        // $task->save();

        return redirect()->route('index')->with('success', 'Task updated successfully!');
    }

    public function destroy(Task $task){
        $task->delete();
        return redirect()->route('index')->with('success', 'Task deleted successfully!');
    }
}


// Salif@15170#