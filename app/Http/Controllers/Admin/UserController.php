<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Permission;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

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
            'users' => $users,
            'totalUsers' => $totalUsers,
            'patientsCount' => $patientsCount,
            'professionalsCount' => $professionalsCount,
            'adminsCount' => $adminsCount,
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
            'user' => $user,
        ]);
    }

    public function toggleStatus(User $user)
    {
        // If you already have is_active column:
        $user->update(['is_active' => !($user->is_active ?? true)]);

        return back()->with('success', 'User status updated successfully!');
    }

    public function create()
    {
        return view('admin.users.create', [
            'roles' => UserRole::cases(),
            'permissions' => Permission::grouped(),
        ]);
    }

    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $data['email_verified_at'] = now(); // Auto-verify admin-created users

        // Convert permissions enum to values
        if (isset($data['permissions']) && is_array($data['permissions'])) {
            $data['permissions'] = array_map(function($permission) {
                return $permission instanceof Permission ? $permission->value : $permission;
            }, $data['permissions']);
        }

        $user = User::create($data);

        return redirect()
            ->route('admin.users.show', $user)
            ->with('success', 'User created successfully!');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', [
            'user' => $user,
            'roles' => UserRole::cases(),
            'permissions' => Permission::grouped(),
        ]);
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->validated();

        // Only update password if provided
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        // Convert permissions enum to values
        if (isset($data['permissions']) && is_array($data['permissions'])) {
            $data['permissions'] = array_map(function($permission) {
                return $permission instanceof Permission ? $permission->value : $permission;
            }, $data['permissions']);
        }

        $user->update($data);

        return redirect()
            ->route('admin.users.show', $user)
            ->with('success', 'User updated successfully!');
    }
}
