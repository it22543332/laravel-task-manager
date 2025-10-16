<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Task; // <-- NEW: Imported Task model for comment functionality
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource (Categories).
     */
    public function index()
    {
        $categories = Category::paginate(10);
        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource (Category).
     */
    public function create()
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }
        return view('categories.create');
    }

    /**
     * Store a newly created resource (Category) in storage.
     */
    public function store(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:Active,Inactive',
        ]);

        Category::create($request->only('name','description','status'));

        return redirect()->route('categories.index')->with('success','Category created!');
    }

    /**
     * Show the form for editing the specified resource (Category).
     */
    public function edit(Category $category)
    {
        if (!Auth::user()->isAdmin()) abort(403);
        return view('categories.edit', compact('category'));
    }

    /**
     * Update the specified resource (Category) in storage.
     */
    public function update(Request $request, Category $category)
    {
        if (!Auth::user()->isAdmin()) abort(403);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:Active,Inactive',
        ]);

        $category->update($request->only('name','description','status'));

        return redirect()->route('categories.index')->with('success','Category updated!');
    }

    /**
     * Remove the specified resource (Category) from storage.
     */
    public function destroy(Category $category)
    {
        if (!Auth::user()->isAdmin()) abort(403);
        $category->delete();
        return redirect()->route('categories.index')->with('success','Category deleted!');
    }

    // --- NEW TASK COMMENT FUNCTIONALITY ---

    /**
     * Store a new Comment for a specific Task.
     * NOTE: This method was renamed from 'store' to 'postComment'
     * to avoid conflict with the Category store method above.
     */
    public function postComment(Request $r, Task $task)
    {
        $r->validate(['body'=>'required|string']);

        $task->comments()->create([
            'body'=>$r->body,
            'user_id'=>Auth::id()
        ]);

        return redirect()->route('tasks.show',$task)->with('success','Comment posted');
    }
}
