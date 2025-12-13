# Certified Prescription System - Implementation Guide

## Overview
The MindCare platform now includes a comprehensive certified prescription system that allows authorized resource persons (doctors) to create, issue, and manage digital prescriptions for their patients.

## Key Features

### 1. **Who Can Issue Prescriptions**
- Only resource persons with the `can_prescribe` flag set to `true` in their profile
- Typically psychiatrists, medical doctors, or other licensed healthcare providers
- Authorization is enforced via `PrescriptionPolicy`

### 2. **What Makes a Prescription "Certified"**
Each prescription includes:
- **Doctor's Full Name**: From the user account
- **License Number**: Stored in `resource_person_profiles.license_number`
- **Clinic/Organization Name**: Stored in `resource_person_profiles.clinic_name`
- **Digital Signature**: Image stored at `resource_person_profiles.signature_path`
- **Unique Prescription Code**: Auto-generated (e.g., MC-2025-000123)
- **Verification Code**: 10-character unique code for public verification
- **QR Code/URL**: Printed on PDF for easy verification

### 3. **Verification System**
Public verification available at:
```
https://yourdomain.com/prescriptions/verify/{verification_code}
```

When accessed, the system:
- Shows "valid & unchanged" if status is `issued` and not expired
- Shows "revoked" if the doctor has revoked the prescription
- Shows "expired" if past the expiration date
- Displays limited info (doctor name, license, issue date) for privacy

## Database Schema

### Prescriptions Table
```php
- id (bigint, primary key)
- booking_id (foreign key to bookings)
- patient_id (foreign key to users)
- resource_person_id (foreign key to users)
- prescription_code (string, unique) - e.g., "MC-2025-000123"
- verification_code (string, unique) - 10-char code
- data (json) - Contains: diagnosis, notes, follow-up instructions, patient details
- pdf_path (string, nullable) - Storage path for generated PDF
- status (enum) - issued | revoked | expired
- issued_at (timestamp)
- expires_at (timestamp, nullable)
- created_at, updated_at
```

### Prescription Items Table
```php
- id (bigint, primary key)
- prescription_id (foreign key)
- drug_name (string)
- dosage (string)
- frequency (string)
- duration (string)
- notes (text, nullable)
- created_at, updated_at
```

### Resource Person Profile (Enhanced)
```php
Added fields:
- can_prescribe (boolean) - Permission flag
- license_number (string, nullable) - Medical license/registration number
- clinic_name (string, nullable) - Clinic or organization name
- signature_path (string, nullable) - Path to signature image
```

## Workflows

### Doctor Creates Prescription

1. **Access**: Navigate to completed booking details
2. **Authorization Check**: System verifies `can_prescribe` flag
3. **Form**: Fill out prescription form with:
   - Diagnosis (optional)
   - Medications (name, dosage, frequency, duration, notes)
   - General notes
   - Follow-up instructions
   - Expiration date (optional)
4. **Submit**: Creates prescription record and prescription items
5. **PDF Generation**: Background job generates professional PDF
6. **Notification**: Patient receives email/in-app notification

### Patient Views/Downloads Prescription

1. **Access Points**:
   - From booking details page
   - From `/patient/prescriptions` list page
2. **View Details**: See all prescription information
3. **Download PDF**: Secure download with authorization check
4. **PDF Contents**:
   - MindCare branding
   - Prescription code and status badge
   - Patient information
   - Diagnosis (if provided)
   - Medication table with all details
   - Doctor information and signature
   - Verification URL at footer

### Public Verification

1. **Access**: Anyone can visit `/prescriptions/verify/{code}`
2. **Display**: Shows limited information:
   - Prescription code
   - Patient name (first name only for privacy)
   - Doctor name and license number
   - Issue date and expiry date
   - Current status with visual indicator
3. **Privacy**: Does not show medications, diagnosis, or sensitive notes

## Routes

### Resource Person (Doctor) Routes
```php
GET  /resource-person/prescriptions                           - List all prescriptions
GET  /resource-person/bookings/{booking}/prescription/create  - Show create form
POST /resource-person/bookings/{booking}/prescription         - Store new prescription
GET  /resource-person/prescriptions/{prescription}            - View prescription details
PATCH /resource-person/prescriptions/{prescription}/revoke    - Revoke prescription
```

### Patient Routes
```php
GET /patient/prescriptions                            - List all prescriptions
GET /patient/prescriptions/{prescription}             - View prescription details
GET /patient/prescriptions/{prescription}/download    - Download PDF
```

### Public Routes
```php
GET  /prescriptions/verify/{code}        - Verify prescription by code
POST /prescriptions/verify               - Verify by entering code manually
```

## Authorization (PrescriptionPolicy)

- **create**: Only resource persons with `can_prescribe = true`
- **view**: Patient, doctor who created it, or admin
- **update**: Doctor who created it (before issuance only)
- **revoke**: Doctor who created it, or admin
- **download**: Same as view
- **delete**: Admins only (hard delete)

## PDF Generation

### Technology
- Uses `barryvdh/laravel-dompdf` package
- Template: `resources/views/prescriptions/pdf.blade.php`

### PDF Features
- Professional medical document layout
- MindCare branding and logo
- Status badge (issued/revoked/expired)
- Patient and doctor information sections
- Formatted medication table
- Notes and instructions sections
- Doctor signature image (if uploaded)
- Verification URL and code in footer

### Storage
- PDFs stored in `storage/app/prescriptions/`
- Filename format: `{prescription_code}.pdf`
- Served via authenticated download route (not public)

## Notifications

### PrescriptionReady Notification
Sent when PDF is generated:
- **Channels**: Email and database
- **Email**: Professional template with action button
- **Database**: Stored for in-app notifications
- **Content**: Doctor name, prescription code, issue date, download link

## Security Features

1. **Authorization**: Policy-based access control
2. **Unique Codes**: Auto-generated, collision-resistant
3. **Secure Downloads**: Only authorized users can download PDFs
4. **Private Storage**: PDFs not publicly accessible
5. **Limited Public Info**: Verification shows minimal data
6. **Audit Trail**: Timestamps for creation, issuance, revocation
7. **Status Tracking**: Cannot be modified after issuance

## Installation Steps

### 1. Install PDF Package
```bash
composer require barryvdh/laravel-dompdf
```

### 2. Run Migrations
```bash
php artisan migrate
```

### 3. Configure Queue (if not already)
The PDF generation uses queued jobs. Ensure queue configuration in `.env`:
```env
QUEUE_CONNECTION=database  # or redis, sync for development
```

Run queue worker:
```bash
php artisan queue:work
```

### 4. Storage Link (if not already created)
```bash
php artisan storage:link
```

### 5. Update Resource Person Profiles
Set `can_prescribe = true` for authorized doctors:
```php
$profile = ResourcePersonProfile::find($id);
$profile->update([
    'can_prescribe' => true,
    'license_number' => 'MD-12345',
    'clinic_name' => 'City Mental Health Clinic',
    // 'signature_path' => 'signatures/doctor-signature.png' // Upload via profile
]);
```

## Usage Examples

### Creating a Prescription (Doctor)
1. Navigate to: `/resource-person/bookings/{booking}`
2. Click "Create Prescription" button (only shown for completed bookings)
3. Fill form with medications and notes
4. Submit - PDF generates in background
5. Patient receives notification

### Viewing Prescriptions (Patient)
1. Navigate to: `/patient/prescriptions`
2. See list of all prescriptions with status
3. Click to view details
4. Download PDF button available

### Verifying a Prescription (Public/Pharmacy)
1. Scan QR code or visit URL from PDF
2. See verification page with status
3. Confirm authenticity and current status

## Extending the System

### Adding SMS Notifications
In `GeneratePrescriptionPdf` job, add:
```php
// Send SMS notification
$this->prescription->patient->notify(new PrescriptionReadySms($this->prescription));
```

### Adding Prescription Templates
Create common medication templates for quick prescription creation.

### Adding E-Signature
Integrate digital signature APIs for enhanced security.

### Adding Pharmacy Integration
Create API endpoints for pharmacies to verify and fulfill prescriptions.

## Maintenance

### Expiring Old Prescriptions
Create a scheduled command:
```php
// In App\Console\Kernel
$schedule->command('prescriptions:expire')->daily();
```

### Auditing
Log all prescription actions (create, view, download, revoke) for compliance.

### Backup
Ensure regular backups of:
- Database (prescription records)
- Storage (PDF files)
- Signature images

## Compliance Notes

- This system provides **platform-level verifiable documents**
- It is **not** a full national eRx system
- Ensure compliance with local medical regulations
- Consider HIPAA or equivalent privacy laws
- Implement appropriate data retention policies
- Obtain legal review before production use

## Support

For issues or enhancements:
1. Check logs: `storage/logs/laravel.log`
2. Review failed jobs: `failed_jobs` table
3. Test PDF generation: Use queue sync for debugging
4. Verify permissions: Check `PrescriptionPolicy`

---

**Implementation Complete** ✓
All components are in place and ready for testing.
