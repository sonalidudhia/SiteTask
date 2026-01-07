<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class PasswordController extends Controller
{
    public function showChangePasswordForm(): View
    {
        return view('auth.change-password');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        // Only admins can change their password
        if (! auth()->user()->is_admin) {
            abort(403, 'Workers cannot change their password');
        }

        $validated = $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        // Verify current password
        if (! Hash::check($validated['current_password'], auth()->user()->password)) {
            return back()->withErrors([
                'current_password' => 'The current password is incorrect.',
            ]);
        }

        // Update password
        auth()->user()->update([
            'password' => $validated['new_password'],
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Password changed successfully!');
    }
}
