<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserRole;
use App\Enums\Permission;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Builder;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property UserRole $role
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read \App\Models\PatientProfile|null $patientProfile
 * @property-read \App\Models\ResourcePersonProfile|null $resourcePersonProfile
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AvailabilitySlot> $availabilitySlots
 * @property-read int|null $availability_slots_count
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Booking> $patientBookings
 * @property-read int|null $patient_bookings_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PlatformFeedback> $platformFeedback
 * @property-read int|null $platform_feedback_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Prescription> $prescriptionsAsDoctor
 * @property-read int|null $prescriptions_as_doctor_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Prescription> $prescriptionsAsPatient
 * @property-read int|null $prescriptions_as_patient_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Booking> $resourcePersonBookings
 * @property-read int|null $resource_person_bookings_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Review> $reviewsGiven
 * @property-read int|null $reviews_given_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Review> $reviewsReceived
 * @property-read int|null $reviews_received_count
 * @method static Builder<static>|User admins()
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static Builder<static>|User newModelQuery()
 * @method static Builder<static>|User newQuery()
 * @method static Builder<static>|User patients()
 * @method static Builder<static>|User professionals()
 * @method static Builder<static>|User query()
 * @method static Builder<static>|User whereCreatedAt($value)
 * @method static Builder<static>|User whereEmail($value)
 * @method static Builder<static>|User whereEmailVerifiedAt($value)
 * @method static Builder<static>|User whereId($value)
 * @method static Builder<static>|User whereName($value)
 * @method static Builder<static>|User wherePassword($value)
 * @method static Builder<static>|User whereRememberToken($value)
 * @method static Builder<static>|User whereRole($value)
 * @method static Builder<static>|User whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'permissions',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'permissions' => 'array',
        ];
    }

    /**
     * Check if user has a specific role
     */
    public function hasRole(UserRole $role): bool
    {
        return $this->role === $role;
    }

    /**
     * Check if user is a patient
     */
    public function isPatient(): bool
    {
        return $this->role === UserRole::PATIENT;
    }

    /**
     * Check if user is a resource person
     */
    public function isResourcePerson(): bool
    {
        return $this->role === UserRole::RESOURCE_PERSON;
    }

    /**
     * Check if user is an admin
     */
    public function isAdmin(): bool
    {
        return $this->role === UserRole::ADMIN;
    }

    /**
     * Get the patient profile
     */
    public function patientProfile(): HasOne
    {
        return $this->hasOne(PatientProfile::class);
    }

    /**
     * Get the resource person profile
     */
    public function resourcePersonProfile(): HasOne
    {
        return $this->hasOne(ResourcePersonProfile::class);
    }

    /**
     * Get bookings where this user is the resource person
     */
    public function resourcePersonBookings()
    {
        return $this->hasMany(Booking::class, 'resource_person_id');
    }

    /**
     * Get bookings where this user is the patient
     */
    public function patientBookings()
    {
        return $this->hasMany(Booking::class, 'patient_id');
    }

    /**
     * Get availability slots for resource person
     */
    public function availabilitySlots()
    {
        return $this->hasMany(AvailabilitySlot::class, 'resource_person_id');
    }

    /**
     * Get reviews written by this patient
     */
    public function reviewsGiven()
    {
        return $this->hasMany(Review::class, 'patient_id');
    }

    /**
     * Get reviews received by this resource person
     */
    public function reviewsReceived()
    {
        return $this->hasMany(Review::class, 'resource_person_id');
    }

    /**
     * Get platform feedback submitted by this user
     */
    public function platformFeedback()
    {
        return $this->hasMany(PlatformFeedback::class);
    }

    /**
     * Get prescriptions where this user is the patient
     */
    public function prescriptionsAsPatient()
    {
        return $this->hasMany(Prescription::class, 'patient_id');
    }

    /**
     * Get prescriptions created by this user as a doctor
     */
    public function prescriptionsAsDoctor()
    {
        return $this->hasMany(Prescription::class, 'resource_person_id');
    }

    /**
     * Check if user has a specific permission
     */
    public function hasPermission(Permission $permission): bool
    {
        if (!$this->isAdmin()) {
            return false;
        }

        // If no permissions array exists, grant all permissions (backward compatibility)
        if (empty($this->permissions)) {
            return true;
        }

        return in_array($permission->value, $this->permissions);
    }

    /**
     * Check if user has any of the given permissions
     */
    public function hasAnyPermission(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if ($this->hasPermission($permission)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Check if user has all of the given permissions
     */
    public function hasAllPermissions(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if (!$this->hasPermission($permission)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Grant a permission to the user
     */
    public function grantPermission(Permission $permission): void
    {
        $permissions = $this->permissions ?? [];
        if (!in_array($permission->value, $permissions)) {
            $permissions[] = $permission->value;
            $this->permissions = $permissions;
            $this->save();
        }
    }

    /**
     * Revoke a permission from the user
     */
    public function revokePermission(Permission $permission): void
    {
        $permissions = $this->permissions ?? [];
        $permissions = array_filter($permissions, fn($p) => $p !== $permission->value);
        $this->permissions = array_values($permissions);
        $this->save();
    }

    /**
     * Sync user permissions
     */
    public function syncPermissions(array $permissions): void
    {
        $this->permissions = array_map(fn($p) => $p instanceof Permission ? $p->value : $p, $permissions);
        $this->save();
    }

    public function scopePatients(Builder $q): Builder
{
    return $q->where('role', 'patient');
}

public function scopeProfessionals(Builder $q): Builder
{
    return $q->where('role', 'resource_person');
}

public function scopeAdmins(Builder $q): Builder
{
    return $q->where('role', 'admin');
}
public function servicePrograms()
{
    return $this->hasMany(ServiceProgram::class, 'resource_person_id');
}

}
