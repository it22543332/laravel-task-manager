<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Category;
use App\Models\Attachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TaskController extends Controller
{
    public function __construct()
    {
        // Protect all routes in this controller with auth middleware
        $this->middleware('auth');
    }

    // ===================== LIST TASKS =====================
    public function index(Request $request)
    {
        $query = Task::with('category', 'user', 'attachments');

        // Non-admin users see only their own tasks
        if (!Auth::user()->isAdmin()) {
            $query->where('user_id', Auth::id());
        }

        // Search by title or description
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tasks = $query->orderBy('deadline', 'asc')->paginate(15);
        $categories = Category::where('status', 'active')->get();

        return view('tasks.index', compact('tasks', 'categories'));
    }

    // ===================== CREATE TASK FORM =====================
    public function create()
    {
        $categories = Category::where('status', 'active')->get();
        return view('tasks.create', compact('categories'));
    }

    // ===================== STORE TASK =====================
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'deadline'    => 'required|date|after_or_equal:today',
            'category_id' => 'required|exists:categories,id',
            'status'      => 'required|in:pending,in_progress,done',
            'attachment'  => 'nullable|file|max:10240'
        ]);

        $task = Task::create([
            'title'           => $request->title,
            'description'     => $request->description,
            'category_id'     => $request->category_id,
            'user_id'         => Auth::id(),
            'assignment_date' => now(),
            'deadline'        => $request->deadline,
            'status'          => $request->status,
            'progress'        => $request->input('progress', 0),
        ]);

        $this->handleAttachment($request, $task);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully!');
    }

    // ===================== EDIT TASK FORM =====================
    public function edit(Task $task)
    {
        $this->authorizeTask($task);
        $categories = Category::where('status', 'active')->get();
        return view('tasks.edit', compact('task', 'categories'));
    }

    // ===================== UPDATE TASK =====================
    public function update(Request $request, Task $task)
    {
        $this->authorizeTask($task);

        $request->validate([
            'title'       => 'required|string|max:255',
            'deadline'    => 'required|date|after_or_equal:today',
            'category_id' => 'required|exists:categories,id',
            'status'      => 'required|in:pending,in_progress,done',
            'progress'    => 'nullable|integer|min:0|max:100',
            'attachment'  => 'nullable|file|max:10240'
        ]);

        $task->update($request->only(['title', 'description', 'category_id', 'deadline', 'status', 'progress']));

        $this->handleAttachment($request, $task);

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully!');
    }

    // ===================== DELETE TASK =====================
    public function destroy(Task $task)
    {
        $this->authorizeTask($task);

        // Delete attachments from storage
        foreach ($task->attachments as $attachment) {
            Storage::disk('public')->delete($attachment->path);
        }

        $task->delete();

        return back()->with('success', 'Task deleted successfully.');
    }

    // ===================== ATTACHMENT HANDLER =====================
    protected function handleAttachment(Request $request, Task $task)
    {
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $path = $file->store('attachments', 'public');

            $task->attachments()->create([
                'filename'    => $file->getClientOriginalName(),
                'path'        => $path,
                'mime'        => $file->getClientMimeType(),
                'size'        => $file->getSize(),
                'uploaded_by' => Auth::id(),
            ]);
        }
    }

    // ===================== AUTHORIZATION CHECK =====================
    protected function authorizeTask(Task $task)
    {
        if (!Auth::user()->isAdmin() && $task->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}
