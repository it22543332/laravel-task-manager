<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index()
    {
        if (Auth::user()->isAdmin()) {
            $tasks = Task::with('user','category')->paginate(10);
        } else {
            $tasks = Task::with('category')->where('user_id', Auth::id())->paginate(10);
        }
        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        $categories = Category::where('status','Active')->get();
        return view('tasks.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|string|max:255',
            'description'=>'required',
            'category_id'=>'required|exists:categories,id',
            'deadline'=>'required|date|after:today',
            'status'=>'required|in:Pending,In Progress,Completed'
        ]);

        Task::create([
            'name'=>$request->name,
            'description'=>$request->description,
            'category_id'=>$request->category_id,
            'user_id'=>Auth::id(),
            'assignment_date'=>now()->toDateString(),
            'deadline'=>$request->deadline,
            'status'=>$request->status,
        ]);

        return redirect()->route('tasks.index')->with('success','Task created successfully!');
    }

    public function edit(Task $task)
    {
        if (!Auth::user()->isAdmin() && $task->user_id != Auth::id()) {
            abort(403);
        }
        $categories = Category::where('status','Active')->get();
        return view('tasks.edit', compact('task','categories'));
    }

    public function update(Request $request, Task $task)
    {
        if (!Auth::user()->isAdmin() && $task->user_id != Auth::id()) {
            abort(403);
        }

        $request->validate([
            'name'=>'required|string|max:255',
            'description'=>'required',
            'category_id'=>'required|exists:categories,id',
            'deadline'=>'required|date|after:today',
            'status'=>'required|in:Pending,In Progress,Completed'
        ]);

        $task->update($request->only('name','description','category_id','deadline','status'));

        return redirect()->route('tasks.index')->with('success','Task updated successfully!');
    }

    public function destroy(Task $task)
    {
        if (!Auth::user()->isAdmin() && $task->user_id != Auth::id()) {
            abort(403);
        }
        $task->delete();
        return redirect()->route('tasks.index')->with('success','Task deleted successfully!');
    }
}
