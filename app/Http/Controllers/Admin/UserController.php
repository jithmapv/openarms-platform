<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $baseQuery = User::query();

        // Search by name or email (applies to counts + list)
        if ($request->filled('search')) {
            $search = $request->string('search')->toString();

            $baseQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Counts (use clones so conditions don't leak)
        $totalUsers = (clone $baseQuery)->count();
        $patientsCount = (clone $baseQuery)->where('role', 'patient')->count();
        $professionalsCount = (clone $baseQuery)->where('role', 'resource_person')->count();
        $adminsCount = (clone $baseQuery)->where('role', 'admin')->count();

        // List (role filter applies only to table)
        $listQuery = clone $baseQuery;

        if ($request->filled('role')) {
            $listQuery->where('role', $request->string('role')->toString());
        }

        $users = $listQuery
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', [
            'vm' => [
                'title' => 'User Management',
                'users' => $users,
                'totalUsers' => $totalUsers,
                'patientsCount' => $patientsCount,
                'professionalsCount' => $professionalsCount,
                'adminsCount' => $adminsCount,
            ],
        ]);
    }

    public function show(User $user)
    {
        if ($user->isPatient()) {
            $user->load('patientProfile');
        } elseif ($user->isResourcePerson()) {
            $user->load(['resourcePersonProfile.qualifications', 'resourcePersonProfile.services']);
        }

        return view('admin.users.show', [
            'vm' => [
                'title' => 'User Details',
                'user' => $user,
            ],
        ]);
    }

    public function toggleStatus(User $user)
    {
        // If you already have is_active column:
        $user->update(['is_active' => !($user->is_active ?? true)]);

        return back()->with('success', 'User status updated successfully!');
    }
}
