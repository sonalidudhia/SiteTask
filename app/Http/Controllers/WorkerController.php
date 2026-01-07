<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\View\View;

class WorkerController extends Controller
{
    public function dashboard(): View
    {
        $allTasks = auth()->user()->tasks()->orderBy('due_date', 'asc')->get();
        $pendingTasks = auth()->user()->tasks()->where('status', 'pending')->orderBy('due_date', 'asc')->get();
        $completedTasks = auth()->user()->tasks()->where('status', 'completed')->orderBy('updated_at', 'desc')->get();

        $pendingCount = $pendingTasks->count();
        $completedCount = $completedTasks->count();

        return view('worker.dashboard', compact('pendingTasks', 'completedTasks', 'pendingCount', 'completedCount', 'allTasks'));
    }
}
