<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('q');
        $status = $request->input('status');
        
        $users = User::when($search, function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            })
            ->when($status, function($q) use ($status) {
                $q->where('account_status', $status);
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();
            
        return view('admin.users.index', compact('users', 'search', 'status'));
    }

    public function show(User $user)
    {
        $user->load('businessProfiles', 'listings', 'ads', 'payments');
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20|unique:users,phone,' . $user->id,
            'membership_type' => 'required|in:free,premium,lifetime',
            'account_status' => 'required|in:active,inactive,suspended',
            'is_admin' => 'boolean',
        ]);

        $user->update($validated);

        return redirect()->route('admin.users.show', $user)
            ->with('success', 'User updated successfully');
    }

    public function suspend(User $user)
    {
        $user->update(['account_status' => 'suspended']);

        return back()->with('success', 'User suspended successfully');
    }

    public function activate(User $user)
    {
        $user->update(['account_status' => 'active']);

        return back()->with('success', 'User activated successfully');
    }

    public function unlock(User $user)
    {
        $user->update(['login_attempts' => 0, 'locked_until' => null]);

        return back()->with('success', 'User account unlocked successfully');
    }

    public function destroy(User $user)
    {
        if ($user->is_admin) {
            return back()->with('error', 'Cannot delete admin users');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully');
    }
}
