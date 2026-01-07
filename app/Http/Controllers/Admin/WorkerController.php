<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class WorkerController extends Controller
{
    public function index(): View
    {
        $workers = auth()->user()->workers()->paginate(15);

        return view('admin.workers.index', compact('workers'));
    }

    public function create(): View
    {
        return view('admin.workers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'role' => 'required|in:worker,observer',
            'observer_can_view_projects' => 'boolean',
            'observer_can_edit_tasks' => 'boolean',
        ]);

        // Generate unique username from name
        $baseUsername = Str::slug($validated['name']);
        $username = $baseUsername;
        $counter = 1;

        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . '-' . $counter;
            $counter++;
        }

        // Generate temporary password (predictable pattern: FirstName + phone last 4 digits + random 4 chars)
        $tempPassword = ucfirst(Str::before($validated['name'], ' ')) .
            substr($validated['phone_number'], -4) .
            Str::random(4);

        $worker = User::create([
            'name' => $validated['name'],
            'email' => $username . '@sitetask.local',
            'phone_number' => $validated['phone_number'],
            'username' => $username,
            'password' => $tempPassword,
            'is_admin' => false,
            'admin_id' => auth()->id(),
            'role' => $validated['role'],
            'observer_can_view_projects' => $validated['observer_can_view_projects'] ?? ($validated['role'] === 'observer' ? true : false),
            'observer_can_edit_tasks' => $validated['observer_can_edit_tasks'] ?? false,
        ]);

        return redirect()->route('admin.workers.show', $worker)
            ->with('success', 'User created successfully!')
            ->with('temp_password', $tempPassword);
    }

    public function show(User $worker): View
    {
        // Verify the worker belongs to this admin
        if ($worker->admin_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $tempPassword = session('temp_password');

        return view('admin.workers.show', compact('worker', 'tempPassword'));
    }

    public function edit(User $worker): View
    {
        // Verify the worker belongs to this admin
        if ($worker->admin_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        return view('admin.workers.edit', compact('worker'));
    }

    public function update(Request $request, User $worker): RedirectResponse
    {
        // Verify the worker belongs to this admin
        if ($worker->admin_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'role' => 'required|in:worker,observer',
            'observer_can_view_projects' => 'boolean',
            'observer_can_edit_tasks' => 'boolean',
        ]);

        $worker->update([
            'name' => $validated['name'],
            'phone_number' => $validated['phone_number'],
            'role' => $validated['role'],
            'observer_can_view_projects' => $validated['observer_can_view_projects'] ?? ($validated['role'] === 'observer' ? true : false),
            'observer_can_edit_tasks' => $validated['observer_can_edit_tasks'] ?? false,
        ]);

        return redirect()->route('admin.workers.show', $worker)
            ->with('success', 'User updated successfully!');
    }

    public function destroy(User $worker): RedirectResponse
    {
        // Verify the worker belongs to this admin
        if ($worker->admin_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $name = $worker->name;
        $worker->delete();

        return redirect()->route('admin.workers.index')
            ->with('success', "Worker '$name' deleted successfully!");
    }

    public function resetPassword(User $worker): RedirectResponse
    {
        // Verify the worker belongs to this admin
        if ($worker->admin_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        // Generate new temporary password
        $tempPassword = ucfirst(Str::before($worker->name, ' ')) .
            substr($worker->phone_number, -4) .
            Str::random(4);

        $worker->update(['password' => $tempPassword]);

        return redirect()->route('admin.workers.show', $worker)
            ->with('success', 'Password reset successfully!')
            ->with('temp_password', $tempPassword);
    }
}
