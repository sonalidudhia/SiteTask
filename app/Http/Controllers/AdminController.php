<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $admin = auth()->user();
        $projects = $admin->projects;
        $totalTasks = Task::whereIn('project_id', $projects->pluck('id'))->count();
        $recentTasks = Task::whereIn('project_id', $projects->pluck('id'))->latest()->take(5)->get();

        return view('admin.dashboard', compact('recentTasks', 'totalTasks'));
    }

    public function tasks(): View
    {
        $admin = auth()->user();
        $projectIds = $admin->projects()->pluck('id');

        // Get all tasks for this admin's projects
        $allTasks = Task::whereIn('project_id', $projectIds)->with('project', 'user')->get();

        // Separate by status and sort
        $pendingTasks = $allTasks->filter(static fn ($t) => $t->status === 'pending')->sortBy('due_date');
        $completedTasks = $allTasks->filter(static fn ($t) => $t->status === 'completed')->sortByDesc('updated_at');

        return view('admin.tasks', compact('pendingTasks', 'completedTasks'));
    }

    public function viewTask(Task $task): View
    {
        $admin = auth()->user();

        // Verify that the task belongs to one of this admin's projects
        if (! $admin->projects()->where('id', $task->project_id)->exists()) {
            abort(403, 'Unauthorized');
        }

        $task->load('project', 'user', 'attachments');

        return view('admin.task-show', compact('task'));
    }
}
