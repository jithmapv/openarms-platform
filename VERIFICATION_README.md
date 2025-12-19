# 🏥 Doctor Onboarding & Verification System

A comprehensive verification system for healthcare consultation platforms that ensures only qualified and verified professionals can accept patient bookings.

## 📖 Documentation Index

| Document                                                         | Purpose                                               | Audience                     |
| ---------------------------------------------------------------- | ----------------------------------------------------- | ---------------------------- |
| **[IMPLEMENTATION_SUMMARY.md](IMPLEMENTATION_SUMMARY.md)**       | High-level overview of features and what's been built | Project Managers, Team Leads |
| **[VERIFICATION_SYSTEM_GUIDE.md](VERIFICATION_SYSTEM_GUIDE.md)** | Complete technical documentation (200+ lines)         | Developers, Architects       |
| **[SETUP_INSTRUCTIONS.md](SETUP_INSTRUCTIONS.md)**               | Step-by-step setup with troubleshooting               | Developers, DevOps           |
| **[IMPLEMENTATION_CHECKLIST.md](IMPLEMENTATION_CHECKLIST.md)**   | Task checklist for complete integration               | Project Managers, Developers |
| **[QUICK_REFERENCE.md](QUICK_REFERENCE.md)**                     | Quick commands, methods, and tips                     | Developers (daily use)       |
| **[schedule-config-example.php](schedule-config-example.php)**   | Laravel 11 scheduling configuration                   | DevOps, Developers           |

---

## 🎯 System Overview

### What's Been Built

This system provides a complete doctor onboarding and verification workflow:

1. **Profile Completion System** - LinkedIn-style qualifications and experience
2. **Document Verification** - NIC, licenses, utility bills, bank statements
3. **Progress Tracking** - Real-time score calculation (0-100%)
4. **Verification Gating** - Only verified doctors visible to patients
5. **License Expiry Tracking** - Automated 30-day notifications
6. **Bank Account Verification** - Admin approval workflow
7. **Session Management** - Fixed 1-hour online sessions
8. **Rate Control** - Minimum hourly rate enforcement (2000 LKR default)
9. **Booking Protection** - Prevents overlapping appointments
10. **Admin Panel** - Complete verification management interface

### Verification Workflow

```
Doctor Signs Up → Completes Profile → Submits for Review → Admin Approves → Goes Live
   (pending)         (score 0-100%)    (pending_review)      (verified)    (searchable)
```

---

## 🚀 Quick Start

### 1. Install

```bash
# Run migrations
php artisan migrate

# Seed initial data (languages & specializations)
php artisan db:seed --class=LanguageSeeder
php artisan db:seed --class=SpecializationSeeder
```

### 2. Configure

Add to your Laravel 11 `bootstrap/app.php` or `routes/console.php`:

```php
use Illuminate\Support\Facades\Schedule;

Schedule::command('licenses:check-expiring')->daily();
```

### 3. Add Routes

Copy route definitions from [SETUP_INSTRUCTIONS.md](SETUP_INSTRUCTIONS.md) to `routes/web.php`

### 4. Test

```bash
# Test license expiry command
php artisan licenses:check-expiring

# Start scheduler (development)
php artisan schedule:work
```

### 5. Build Views

Create frontend views for:

-   Doctor verification dashboard
-   Profile forms (education, experience, certifications)
-   Document upload interface
-   Admin verification panel

**See [IMPLEMENTATION_CHECKLIST.md](IMPLEMENTATION_CHECKLIST.md) for complete task list.**

---

## 📊 Key Features

### For Doctors

✅ **Structured Onboarding** - Clear steps with progress tracking  
✅ **LinkedIn-Style Profile** - Professional qualifications display  
✅ **Document Management** - Secure upload with status tracking  
✅ **Real-Time Feedback** - See completion percentage instantly  
✅ **Verification Visibility** - Know exactly what's needed

### For Admins

✅ **Centralized Review** - All pending verifications in one place  
✅ **Document Preview** - Review uploaded documents easily  
✅ **Approve/Reject Workflow** - With notes and feedback  
✅ **Expiry Tracking** - Automated license expiry notifications  
✅ **Bank Verification** - Separate approval for payment details

### For Patients

✅ **Verified Professionals** - Only see qualified doctors  
✅ **Detailed Profiles** - Education, experience, certifications  
✅ **Transparent Information** - Specializations and languages  
✅ **Protected Bookings** - No double-booking conflicts  
✅ **Fair Pricing** - Minimum rate enforcement

---

## 🗂️ Database Schema

### 9 New Tables

-   `verification_documents` - All uploaded documents with expiry tracking
-   `educational_qualifications` - Degrees and academic background
-   `professional_qualifications` - Work experience and positions
-   `certifications` - Professional certifications and credentials
-   `bank_accounts` - Payment account details
-   `specializations` - Mental health specializations (predefined)
-   `languages` - Spoken languages (predefined)
-   `resource_person_specialization` - Pivot table
-   `resource_person_language` - Pivot table

### 1 Updated Table

-   `resource_person_profiles` - Added 11 new fields including verification status and score

**See [VERIFICATION_SYSTEM_GUIDE.md](VERIFICATION_SYSTEM_GUIDE.md) for detailed schema.**

---

## 💡 Key Concepts

### Verification Score (0-100%)

The score is calculated based on profile completion:

| Component       | Weight | Requirement               |
| --------------- | ------ | ------------------------- |
| Basic Info      | 15%    | Bio, DOB, photo, address  |
| Languages       | 10%    | At least 1 language       |
| Specializations | 10%    | At least 1 specialization |
| Education       | 15%    | At least 1 qualification  |
| Professional    | 10%    | At least 1 experience     |
| Services        | 10%    | At least 1 service        |
| Documents       | 30%    | All 4 docs approved       |

**Profile can be submitted for review only when score reaches 100%.**

### Verification Statuses

1. **pending_profile** - Doctor completing profile (not visible to patients)
2. **pending_admin_review** - Submitted, awaiting admin approval
3. **verified** - Approved, visible to patients
4. **rejected** - Denied, with reason provided

### Document Types

| Type             | Expiry? | Required? |
| ---------------- | ------- | --------- |
| NIC              | No      | Yes       |
| Medical License  | Yes     | Yes       |
| Practice License | Yes     | Optional  |
| Utility Bill     | No      | Yes       |
| Bank Statement   | No      | Yes       |

---

## 🔐 Security Features

-   ✅ Private file storage for sensitive documents
-   ✅ File type and size validation
-   ✅ Authorization policies for admin actions
-   ✅ Status-based access control
-   ✅ Database transactions for booking creation
-   ✅ Admin-only verification approval

---

## 📱 Integration Points

### Controllers Created

1. **ResourcePersonVerificationController** - Handles doctor verification workflow
2. **ProfessionalSearchController** - Example search with verification gating

### Request Validators

1. **StoreServiceProgramRequest** - Validates minimum hourly rate
2. **StoreBookingRequest** - Prevents booking overlaps

### Models Created/Updated

-   7 new models (VerificationDocument, BankAccount, etc.)
-   3 updated models (ResourcePersonProfile, ServiceProgram, Booking)
-   All with proper relationships and helper methods

**See [QUICK_REFERENCE.md](QUICK_REFERENCE.md) for method signatures.**

---

## 🧪 Testing

### Manual Testing Scenarios

1. **Doctor Onboarding Flow**

    - Register → Complete sections → Watch score increase → Submit at 100%

2. **Admin Approval Flow**

    - Review profile → Check documents → Approve/reject with notes

3. **Search Gating**

    - Unverified doctor should NOT appear in patient searches
    - Verified doctor should appear

4. **Booking Overlap Prevention**

    - Try to book same doctor at overlapping times → Should fail

5. **License Expiry**
    - Create license expiring in 25 days → Run command → Check notifications

**See [IMPLEMENTATION_CHECKLIST.md](IMPLEMENTATION_CHECKLIST.md) for detailed test scenarios.**

---

## 📈 Monitoring

Track these metrics after deployment:

-   Number of doctors per verification status
-   Average time from signup to verification
-   Document approval/rejection rates
-   License expiry notification effectiveness
-   Booking overlap prevention count

---

## 🛠️ Maintenance

### Daily Tasks (Automated)

-   License expiry check runs at midnight
-   Notifications sent to doctors and admins

### Weekly Tasks (Manual)

-   Review pending verifications
-   Check rejected profiles for resubmission
-   Monitor document upload trends

### Monthly Tasks (Manual)

-   Review minimum hourly rate setting
-   Update specializations list if needed
-   Check for expired unrenewed licenses

---

## 🐛 Troubleshooting

| Problem                   | Solution                                       |
| ------------------------- | ---------------------------------------------- |
| Migrations fail           | Check foreign key order, disable temporarily   |
| Score always 0            | Call `updateVerificationScore()` after changes |
| Files won't upload        | Check `storage/app/private` permissions        |
| Notifications not sending | Verify mail config and queue worker            |
| Unverified in search      | Apply `->verified()` scope to ALL queries      |

**See [SETUP_INSTRUCTIONS.md](SETUP_INSTRUCTIONS.md) for detailed troubleshooting.**

---

## 🎓 Learning Resources

-   **For Developers:** Start with [VERIFICATION_SYSTEM_GUIDE.md](VERIFICATION_SYSTEM_GUIDE.md)
-   **For Setup:** Follow [SETUP_INSTRUCTIONS.md](SETUP_INSTRUCTIONS.md)
-   **Daily Reference:** Use [QUICK_REFERENCE.md](QUICK_REFERENCE.md)
-   **Project Planning:** Review [IMPLEMENTATION_CHECKLIST.md](IMPLEMENTATION_CHECKLIST.md)

---

## 📋 Implementation Status

### ✅ Completed (100%)

-   Database schema and migrations
-   Models with relationships
-   Business logic and validation
-   Controllers and requests
-   Notifications and commands
-   Seeders for initial data
-   Complete documentation

### 🔲 Pending Integration

-   Frontend views (doctor dashboard, admin panel)
-   Route configuration
-   Authorization policy registration
-   Task scheduling setup
-   Testing and QA

**Estimated time to full integration: 8-10 days**

---

## 📞 Support

For technical questions, refer to:

1. [VERIFICATION_SYSTEM_GUIDE.md](VERIFICATION_SYSTEM_GUIDE.md) - Technical details
2. [SETUP_INSTRUCTIONS.md](SETUP_INSTRUCTIONS.md) - Setup help
3. [QUICK_REFERENCE.md](QUICK_REFERENCE.md) - Quick lookups

---

## 🎉 Ready to Start?

1. **Day 1:** Run migrations and seeders
2. **Day 2-3:** Build doctor verification dashboard
3. **Day 4:** Build admin verification panel
4. **Day 5-6:** Testing
5. **Day 7-8:** Production deployment

**Follow [IMPLEMENTATION_CHECKLIST.md](IMPLEMENTATION_CHECKLIST.md) for step-by-step tasks.**

---

## 📄 License

[Your License Here]

## 👥 Contributors

[Your Team Here]

---

**Implementation Date:** December 19, 2025  
**System Version:** 1.0  
**Status:** ✅ Ready for Integration
