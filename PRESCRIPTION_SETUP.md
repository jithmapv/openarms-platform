# Prescription System - Quick Setup Guide

## Immediate Next Steps

### 1. Install Required Package
```bash
composer require barryvdh/laravel-dompdf
```

### 2. Run Migrations
```bash
php artisan migrate
```
This will:
- Add `can_prescribe`, `license_number`, `clinic_name`, `signature_path` to `resource_person_profiles`
- Create `prescriptions` table
- Create `prescription_items` table

### 3. Configure Queue (Required for PDF Generation)

**Development:**
In `.env`:
```env
QUEUE_CONNECTION=sync
```

**Production:**
```env
QUEUE_CONNECTION=database  # or redis
```

Then create the jobs table if using database queue:
```bash
php artisan queue:table
php artisan migrate
```

Start the queue worker (production only):
```bash
php artisan queue:work
```

### 4. Enable Prescription Rights for Doctors

**Option A: Using the Seeder (Interactive)**
```bash
php artisan db:seed --class=PrescriptionSystemSeeder
```
This will guide you through enabling prescription rights for each resource person.

**Option B: Manually via Tinker**
```bash
php artisan tinker
```
```php
$user = User::where('email', 'doctor@example.com')->first();
$user->resourcePersonProfile->update([
    'can_prescribe' => true,
    'license_number' => 'MD-12345',
    'clinic_name' => 'City Mental Health Clinic'
]);
```

### 5. Add Doctor Signature (Optional but Recommended)

Upload signature image via resource person profile edit page, or manually:
```php
// In tinker or controller
$profile->update([
    'signature_path' => 'signatures/doctor-name.png'
]);
```

Store images in: `storage/app/signatures/`

### 6. Schedule Expiration Command (Production)

Add to `app/Console/Kernel.php`:
```php
protected function schedule(Schedule $schedule)
{
    $schedule->command('prescriptions:expire')->daily();
}
```

## Testing the System

### 1. Create a Test Prescription

1. Log in as a doctor with `can_prescribe = true`
2. Navigate to a **completed** booking: `/resource-person/bookings/{id}`
3. Click "Create Prescription" button
4. Fill out the form:
   - Add at least one medication
   - Optionally add diagnosis and notes
   - Set expiration date if needed
5. Submit

### 2. Verify PDF Generation

**If using sync queue:**
- PDF generates immediately
- Check `storage/app/prescriptions/` for the PDF file

**If using database queue:**
```bash
# Monitor the queue
php artisan queue:work --verbose

# Check failed jobs
php artisan queue:failed
```

### 3. View as Patient

1. Log in as the patient
2. Navigate to `/patient/prescriptions`
3. Click on the prescription
4. Download the PDF

### 4. Test Public Verification

1. Get the verification code from the prescription record
2. Visit: `https://yourdomain.com/prescriptions/verify/{verification_code}`
3. Should see verification page with prescription details

## Common Issues & Solutions

### Issue: "Class 'Barryvdh\DomPDF\Facade\Pdf' not found"
**Solution:** Install the package:
```bash
composer require barryvdh/laravel-dompdf
```

### Issue: PDF not generating
**Solution:** Check the queue is running:
```bash
php artisan queue:work
```
Or set `QUEUE_CONNECTION=sync` for immediate generation.

### Issue: "You do not have permission to create prescriptions"
**Solution:** Enable prescription rights:
```bash
php artisan tinker
```
```php
$user->resourcePersonProfile->update(['can_prescribe' => true]);
```

### Issue: "Prescriptions can only be created for completed bookings"
**Solution:** Ensure the booking status is `completed`:
```php
$booking->update(['status' => BookingStatus::COMPLETED]);
```

### Issue: Storage link not working
**Solution:** Create storage link:
```bash
php artisan storage:link
```

## Routes Reference

### Doctor Access
- List: `/resource-person/prescriptions`
- Create: `/resource-person/bookings/{booking}/prescription/create`
- View: `/resource-person/prescriptions/{prescription}`
- Revoke: PATCH `/resource-person/prescriptions/{prescription}/revoke`

### Patient Access
- List: `/patient/prescriptions`
- View: `/patient/prescriptions/{prescription}`
- Download: `/patient/prescriptions/{prescription}/download`

### Public
- Verify: `/prescriptions/verify/{code}`

## Production Checklist

- [ ] Install `barryvdh/laravel-dompdf` package
- [ ] Run migrations
- [ ] Set up queue worker (database or Redis)
- [ ] Enable prescription rights for authorized doctors
- [ ] Add license numbers and clinic names
- [ ] Upload doctor signatures
- [ ] Configure email notifications
- [ ] Test complete workflow (create, view, download, verify)
- [ ] Schedule `prescriptions:expire` command
- [ ] Set up backup for PDFs and database
- [ ] Review legal/compliance requirements
- [ ] Configure SSL for verification URLs
- [ ] Test on mobile devices

## File Structure

```
app/
├── Console/Commands/
│   └── ExpirePrescriptions.php           # Daily expiration command
├── Http/
│   ├── Controllers/
│   │   ├── ResourcePersonPrescriptionController.php  # Doctor actions
│   │   ├── PatientPrescriptionController.php         # Patient actions
│   │   └── PrescriptionVerificationController.php    # Public verification
│   └── Requests/
│       └── StorePrescriptionRequest.php              # Validation
├── Jobs/
│   └── GeneratePrescriptionPdf.php                   # PDF generation job
├── Models/
│   ├── Prescription.php                              # Main model
│   └── PrescriptionItem.php                          # Medication items
├── Notifications/
│   └── PrescriptionReady.php                         # Patient notification
└── Policies/
    └── PrescriptionPolicy.php                        # Authorization

database/
├── migrations/
│   ├── 2024_12_13_000001_add_can_prescribe_to_resource_person_profiles_table.php
│   ├── 2024_12_13_000002_create_prescriptions_table.php
│   └── 2024_12_13_000003_create_prescription_items_table.php
└── seeders/
    └── PrescriptionSystemSeeder.php                  # Setup helper

resources/views/
├── prescriptions/
│   ├── pdf.blade.php                                 # PDF template
│   └── verify.blade.php                              # Verification page
```

## Need Help?

1. Check the main documentation: `PRESCRIPTION_SYSTEM.md`
2. Review logs: `storage/logs/laravel.log`
3. Check failed jobs: `php artisan queue:failed`
4. Use tinker to inspect data: `php artisan tinker`

---

**Ready to go!** Follow the steps above to get the prescription system up and running.
