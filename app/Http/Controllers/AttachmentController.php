<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskAttachment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AttachmentController extends Controller
{
    public function store(Request $request, Task $task): RedirectResponse
    {
        // Check if user is the assigned worker
        if (auth()->user()->id !== $task->user_id) {
            abort(403, 'You are not authorized to upload attachments to this task.');
        }

        // Check authorization policy
        $attachment = new TaskAttachment();
        $this->authorize('create', $attachment);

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

        return redirect()->route('tasks.view-as-worker', $task)->with('success', 'Photos uploaded successfully!');
    }

    public function destroy(TaskAttachment $attachment): RedirectResponse
    {
        $task = $attachment->task;

        // Check authorization policy
        $this->authorize('delete', $attachment);

        // Delete file from storage
        if (Storage::disk('public')->exists($attachment->file_path)) {
            Storage::disk('public')->delete($attachment->file_path);
        }

        // Delete database record
        $attachment->delete();

        return redirect()->route('tasks.view-as-worker', $task)->with('success', 'Photo deleted successfully!');
    }
}
