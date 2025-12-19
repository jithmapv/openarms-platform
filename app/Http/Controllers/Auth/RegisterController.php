<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PatientProfile;
use App\Models\ResourcePersonProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register', [
            'vm' => [
                'title' => 'Register',
            ],
        ]);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['required', 'in:patient,resource_person,admin'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => UserRole::from($validated['role']),
        ]);

        // Auto-create profile based on role
        match ($user->role) {
            UserRole::PATIENT => PatientProfile::create(['user_id' => $user->id]),
            UserRole::RESOURCE_PERSON => ResourcePersonProfile::create(['user_id' => $user->id]),
            default => null,
        };

        Auth::login($user);

        return redirect()->route($user->role->dashboardRoute())
            ->with('success', 'Registration successful! Welcome to the platform.');
    }
}
