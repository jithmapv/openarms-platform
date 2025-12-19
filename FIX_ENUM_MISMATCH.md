# Fix Verification Status Enum Mismatch

## Problem

The database has `verification_status = 'pending'`, but the enum only supports:

-   `pending_profile`
-   `pending_admin_review`
-   `verified`
-   `rejected`

## Solution Applied

### 1. Updated Enum (Added PENDING case)

The enum now supports both:

-   `PENDING = 'pending'` (for backward compatibility)
-   `PENDING_PROFILE = 'pending_profile'` (new system)

This allows existing records with 'pending' to work immediately.

### 2. Migration Created (Optional Cleanup)

**To standardize all old 'pending' values to 'pending_profile':**

```bash
php artisan migrate
```

This runs the migration: `2025_12_19_064210_fix_verification_status_values.php`

### 3. Manual SQL (If you prefer direct DB update)

**PostgreSQL:**

```sql
-- Check current values
SELECT verification_status, COUNT(*)
FROM resource_person_profiles
GROUP BY verification_status;

-- Update 'pending' to 'pending_profile'
UPDATE resource_person_profiles
SET verification_status = 'pending_profile'
WHERE verification_status = 'pending';

-- Update NULL values
UPDATE resource_person_profiles
SET verification_status = 'pending_profile'
WHERE verification_status IS NULL;
```

**MySQL:**

```sql
-- Check current values
SELECT verification_status, COUNT(*)
FROM resource_person_profiles
GROUP BY verification_status;

-- Update 'pending' to 'pending_profile'
UPDATE resource_person_profiles
SET verification_status = 'pending_profile'
WHERE verification_status = 'pending';

-- Update NULL values
UPDATE resource_person_profiles
SET verification_status = 'pending_profile'
WHERE verification_status IS NULL;
```

## Quick Test

After applying the fix, test in tinker:

```bash
php artisan tinker
```

```php
// Should work now
$profile = App\Models\ResourcePersonProfile::find(21);
echo $profile->verification_status->value; // Should print: pending or pending_profile
echo $profile->verification_status->label(); // Should print: "Pending Verification" or "Pending Profile Completion"

// Check all profiles
App\Models\ResourcePersonProfile::all()->pluck('verification_status')->unique()->toArray();
// Should return array of enum instances, no errors
```

## Recommendation

**Choose Option A or B:**

### Option A: Keep 'pending' (Backward Compatible)

-   ✅ Enum already updated to support 'pending'
-   ✅ No migration needed
-   ✅ Existing data works immediately
-   ⚠️ Two similar statuses ('pending' and 'pending_profile')

**Best for:** Quick fix, minimal disruption

### Option B: Standardize to 'pending_profile' (Cleaner)

-   Run the migration: `php artisan migrate`
-   ✅ All records use new consistent naming
-   ✅ Cleaner long-term
-   ⚠️ Need to update any hardcoded 'pending' references in code

**Best for:** New system, cleaner architecture

## Verify the Fix

1. **Check user 21 specifically:**

```bash
php artisan tinker
```

```php
App\Models\ResourcePersonProfile::whereUserId(21)->first()->verification_status;
```

2. **Test dashboard load:**
   Visit the resource person dashboard and verify no enum errors.

3. **Check all profiles:**

```php
App\Models\ResourcePersonProfile::chunk(100, function($profiles) {
    foreach($profiles as $profile) {
        // This will throw error if any bad values exist
        $status = $profile->verification_status;
        echo "Profile {$profile->id}: {$status->value}\n";
    }
});
```

## Status After Fix

✅ Enum supports 'pending' (backward compatible)
✅ Migration ready to standardize data (optional)
✅ No more enum casting errors
✅ Dashboard should load correctly

## Future Prevention

When creating new resource person profiles, use:

```php
$profile->verification_status = App\Enums\VerificationStatus::PENDING_PROFILE;
// NOT: $profile->verification_status = 'pending';
```

Or in migrations:

```php
$table->string('verification_status')
    ->default(App\Enums\VerificationStatus::PENDING_PROFILE->value);
```
