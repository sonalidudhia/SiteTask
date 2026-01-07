<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\TaskAttachment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function create(Project $project): View
    {
        $this->authorize('view', $project);
        // Only admins can create tasks
        $this->authorize('create', Task::class);

        // Only get workers, not observers
        $workers = User::where('is_admin', false)
            ->where('role', 'worker')
            ->orderBy('name')
            ->get();

        return view('tasks.create', compact('project', 'workers'));
    }

    public function store(Request $request, Project $project): RedirectResponse
    {
        $this->authorize('view', $project);
        // Only admins can store tasks
        $this->authorize('create', Task::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'due_date' => 'nullable|date|after:today',
            'user_id' => 'required|exists:users,id',
        ]);

        // Ensure user_id is a worker, not an observer
        $user = User::find($validated['user_id']);
        if ($user->isObserver() || $user->is_admin) {
            abort(403, 'Tasks can only be assigned to workers.');
        }

        $project->tasks()->create($validated);

        return redirect()->route('projects.show', $project)->with('success', 'Task created successfully.');
    }

    public function show(Task $task): View
    {
        $this->authorize('view', $task);

        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task): View
    {
        $this->authorize('view', $task);
        // Only admins can edit tasks through this method
        $this->authorize('update', $task);

        // Only get workers, not observers
        $workers = User::where('is_admin', false)
            ->where('role', 'worker')
            ->orderBy('name')
            ->get();

        return view('tasks.edit', compact('task', 'workers'));
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $this->authorize('view', $task);
        // Only admins can update tasks through this method
        $this->authorize('update', $task);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'due_date' => 'nullable|date',
            'status' => 'required|in:pending,completed,cancelled',
            'user_id' => 'required|exists:users,id',
        ]);

        // Ensure user_id is a worker, not an observer
        $user = User::find($validated['user_id']);
        if ($user->isObserver() || $user->is_admin) {
            abort(403, 'Tasks can only be assigned to workers.');
        }

        $task->update($validated);

        return redirect()->route('tasks.show', $task)->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $project = $task->project;
        $this->authorize('view', $task);
        // Only admins can delete tasks
        $this->authorize('delete', $task);
        $task->delete();

        return redirect()->route('projects.show', $project)->with('success', 'Task deleted successfully.');
    }

    public function viewAsWorker(Task $task): View
    {
        if (auth()->user()->id !== $task->user_id) {
            abort(403, 'You are not authorized to view this task.');
        }

        return view('tasks.view-worker', compact('task'));
    }

    public function markComplete(Request $request, Task $task): RedirectResponse
    {
        $this->authorize('complete', $task);

        if ($task->status === 'completed') {
            abort(400, 'This task is already completed.');
        }

        // Handle file uploads if present
        if ($request->hasFile('attachments')) {
            $validated = $request->validate([
                'attachments' => 'required|array',
                'attachments.*' => 'required|image|mimes:jpg,jpeg,png|max:5120', // 5MB per file
            ]);

            foreach ($request->file('attachments') as $file) {
                // Store file in storage/app/public/task-attachments
                $path = $file->store("task-attachments/task-{$task->id}", 'public');

                // Create database record
                TaskAttachment::create([
                    'task_id' => $task->id,
                    'file_path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                ]);
            }
        }

        // Mark task as completed
        $task->update(['status' => 'completed']);

        return redirect()->route('worker.dashboard')->with('success', 'Task completed! Photos uploaded and saved.');
    }
}
