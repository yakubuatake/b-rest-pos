<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(10);

        return view('users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,supervisor,cashier,inventory_manager',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
            'is_active' => true,
        ]);

        return redirect()->route('users.index')
            ->with('success', 'Staff account created successfully.');
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => 'required|in:admin,supervisor,cashier,inventory_manager',
        ]);

        if (auth()->id() === $user->id && $validated['role'] !== 'admin') {
            return back()->withErrors([
                'role' => 'You cannot remove your own administrator role.',
            ]);
        }

        if (
            $user->role === 'admin' &&
            $user->is_active &&
            $validated['role'] !== 'admin' &&
            User::where('role', 'admin')->where('is_active', true)->count() <= 1
        ) {
            return back()->withErrors([
                'role' => 'You cannot remove the last active administrator.',
            ]);
        }

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
        ]);

        return redirect()->route('users.index')
            ->with('success', 'Staff account updated successfully.');
    }

    public function toggleStatus(User $user)
    {
        if (auth()->id() === $user->id) {
            return back()->withErrors([
                'account' => 'You cannot deactivate your own account.',
            ]);
        }

        if (
            $user->role === 'admin' &&
            $user->is_active &&
            User::where('role', 'admin')->where('is_active', true)->count() <= 1
        ) {
            return back()->withErrors([
                'account' => 'You cannot deactivate the last active administrator.',
            ]);
        }

        $user->update([
            'is_active' => !$user->is_active,
        ]);

        return redirect()->route('users.index')
            ->with('success', 'Account status updated successfully.');
    }

    public function resetPassword(Request $request, User $user)
    {
        $validated = $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user->update([
            'password' => $validated['password'],
        ]);

        return redirect()->route('users.index')
            ->with('success', 'Password reset successfully.');
    }
}