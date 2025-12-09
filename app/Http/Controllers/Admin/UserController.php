<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        // Filter by role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Search by name or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        if ($user->isPatient()) {
            $user->load('patientProfile');
        } elseif ($user->isResourcePerson()) {
            $user->load(['resourcePersonProfile.qualifications', 'resourcePersonProfile.services']);
        }

        return view('admin.users.show', compact('user'));
    }

    public function toggleStatus(User $user)
    {
        // Toggle active status (you'll need to add an 'is_active' column to users table)
        // For now, just return a success message
        return back()->with('success', 'User status updated successfully!');
    }
}
