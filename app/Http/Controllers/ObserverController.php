<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ObserverController extends Controller
{
    public function dashboard(): View
    {
        // Check if observer has permission to view projects
        if (! auth()->user()->canViewProjects()) {
            abort(403, 'You do not have permission to view projects.');
        }

        // Get all projects globally (no user_id filter)
        $projects = Project::latest()->get();

        // Get all tasks globally (no user_id filter)
        $allTasks = Task::with('project', 'user')->get();

        // Separate tasks by status and sort
        $pendingTasks = $allTasks->filter(static fn ($t) => $t->status === 'pending')->sortBy('due_date');
        $completedTasks = $allTasks->filter(static fn ($t) => $t->status === 'completed')->sortByDesc('updated_at');

        // Get total counts
        $totalProjects = $projects->count();
        $totalTasks = $allTasks->count();

        return view('observer.dashboard', compact('projects', 'pendingTasks', 'completedTasks', 'totalProjects', 'totalTasks'));
    }

    public function viewProject(Project $project): View
    {
        // Check if observer has permission to view projects
        if (! auth()->user()->canViewProjects()) {
            abort(403, 'You do not have permission to view projects.');
        }

        $tasks = $project->tasks()->get();

        return view('observer.projects.show', compact('project', 'tasks'));
    }

    public function viewTask(Task $task): View
    {
        // Check if observer has permission to view projects
        if (! auth()->user()->canViewProjects()) {
            abort(403, 'You do not have permission to view tasks.');
        }

        $attachments = $task->attachments()->get();

        return view('observer.tasks.show', compact('task', 'attachments'));
    }

    public function editTask(Task $task): View
    {
        // Check if observer has permission to edit tasks
        if (! auth()->user()->canEditTasks()) {
            abort(403, 'You do not have permission to edit tasks.');
        }

        // Get only workers (not observers) for task assignment
        $admin = \App\Models\User::find(auth()->user()->admin_id);
        $workers = $admin->getWorkersOnly();

        return view('observer.tasks.edit', compact('task', 'workers'));
    }

    public function updateTask(Request $request, Task $task): RedirectResponse
    {
        // Check if observer has permission to edit tasks
        if (! auth()->user()->canEditTasks()) {
            abort(403, 'You do not have permission to edit tasks.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        // If assigning to someone, ensure it's a worker, not an observer or admin
        if ($validated['assigned_to']) {
            $user = \App\Models\User::find($validated['assigned_to']);
            if ($user->isObserver() || $user->is_admin) {
                return back()->withErrors(['assigned_to' => 'Tasks can only be assigned to workers.']);
            }
        }

        $task->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'user_id' => $validated['assigned_to'],
        ]);

        return redirect()->route('observer.tasks.show', $task)
            ->with('success', 'Task updated successfully!');
    }

    public function allTasks(): View
    {
        // Check if observer has permission to view projects
        if (! auth()->user()->canViewProjects()) {
            abort(403, 'You do not have permission to view tasks.');
        }

        // Get all tasks across all projects
        $allTasks = Task::with('project', 'user')->get();

        // Separate by status and sort
        $pendingTasks = $allTasks->filter(static fn ($t) => $t->status === 'pending')->sortBy('due_date');
        $completedTasks = $allTasks->filter(static fn ($t) => $t->status === 'completed')->sortByDesc('updated_at');

        return view('observer.tasks.index', compact('pendingTasks', 'completedTasks'));
    }
}
