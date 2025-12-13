<?php

namespace App\Policies;

use App\Models\Prescription;
use App\Models\User;
use App\Enums\UserRole;

class PrescriptionPolicy
{
    /**
     * Determine whether the user can view any prescriptions.
     */
    public function viewAny(User $user): bool
    {
        // Patients can view their own prescriptions
        // Doctors can view prescriptions they created
        // Admins can view all
        return true;
    }

    /**
     * Determine whether the user can view the prescription.
     */
    public function view(User $user, Prescription $prescription): bool
    {
        // Patient can view their own prescriptions
        if ($user->id === $prescription->patient_id) {
            return true;
        }

        // Doctor who created the prescription can view it
        if ($user->id === $prescription->resource_person_id) {
            return true;
        }

        // Admin can view all prescriptions
        if ($user->role === UserRole::ADMIN) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can create prescriptions.
     */
    public function create(User $user): bool
    {
        // Only resource persons with can_prescribe flag can create prescriptions
        if ($user->role === UserRole::RESOURCE_PERSON) {
            return $user->resourcePersonProfile?->can_prescribe ?? false;
        }

        return false;
    }

    /**
     * Determine whether the user can update the prescription.
     */
    public function update(User $user, Prescription $prescription): bool
    {
        // Only the doctor who created it can update (before it's issued)
        if ($prescription->status !== 'issued') {
            return false;
        }

        return $user->id === $prescription->resource_person_id;
    }

    /**
     * Determine whether the user can delete the prescription.
     */
    public function delete(User $user, Prescription $prescription): bool
    {
        // Only admins can hard delete prescriptions
        return $user->role === UserRole::ADMIN;
    }

    /**
     * Determine whether the user can revoke the prescription.
     */
    public function revoke(User $user, Prescription $prescription): bool
    {
        // Doctor who created it can revoke
        if ($user->id === $prescription->resource_person_id) {
            return true;
        }

        // Admins can revoke any prescription
        if ($user->role === UserRole::ADMIN) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can download the prescription PDF.
     */
    public function download(User $user, Prescription $prescription): bool
    {
        return $this->view($user, $prescription);
    }
}
