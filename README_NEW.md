# OpenArms

## Mental Health Consultation Platform

A comprehensive online mental health consultation platform connecting patients with licensed mental health professionals.

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?logo=laravel)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php)](https://www.php.net)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4.0-38B2AC?logo=tailwind-css)](https://tailwindcss.com)
[![Stripe](https://img.shields.io/badge/Stripe-Integrated-008CDD?logo=stripe)](https://stripe.com)

## Table of Contents

- [Overview](#overview)
- [Core Features](#core-features)
  - [User Management & Authentication](#-user-management--authentication)
  - [Patient Features](#-patient-features)
  - [Resource Person Features](#-resource-person-healthcare-provider-features)
  - [Admin Features](#-admin-features)
  - [Payment Processing](#-payment-processing)
  - [Calendar & Scheduling](#-calendar--scheduling)
  - [Prescription System](#-prescription-system)
  - [Notification System](#-notification-system)
  - [Review & Rating System](#-review--rating-system)
- [Technical Stack](#technical-stack)
- [System Architecture](#system-architecture)
- [Installation](#installation)
- [Configuration](#configuration)
- [Running the Application](#running-the-application)
- [Testing](#testing)
- [License](#license)

## Overview

OpenArms is a full-featured healthcare consultation platform built with Laravel 12 that enables seamless online mental health services. The system facilitates appointment booking, secure payment processing, video consultations, digital prescriptions, and comprehensive patient-provider communication.

### Key Highlights

- 🏥 **Multi-stakeholder Platform** - Patients, Healthcare Providers, and Administrators
- 💳 **Secure Payment Processing** - Integrated Stripe payments with automatic commission handling
- 📅 **Smart Scheduling** - Google Calendar integration with automatic video conferencing
- 💊 **Digital Prescriptions** - Secure prescription system with PDF generation and public verification
- 📧 **Comprehensive Notifications** - Email and in-app notifications for all key events
- ⭐ **Review System** - Patient reviews with provider responses
- 🔐 **Security-first** - Policy-based authorization, CSRF protection, and secure file storage

## Core Features

### 🔐 User Management & Authentication

- **Multi-role System**: Three distinct user roles (Patient, Resource Person/Healthcare Provider, Admin)
- **Email Verification**: Secure email verification for all new registrations
- **Password Reset**: Secure password recovery via email
- **Profile Management**: Comprehensive profile editing for all user types
- **Account Status Management**: Admin control over user account activation/deactivation
- **Role-based Access Control**: Granular permissions and middleware protection

### 👥 Patient Features

#### Booking & Appointments

- **Search Professionals**: Browse and search mental health professionals by specialty, availability, and ratings
- **Service Discovery**: View detailed profiles of healthcare providers with qualifications and certifications
- **Online Booking**: Book appointments with available time slots
- **Flexible Scheduling**: Reschedule appointments up to 24 hours before the appointment time
- **Cancellation with Refunds**: Cancel bookings with automatic refund processing based on cancellation policy
- **Booking History**: View complete history of upcoming and past appointments
- **Real-time Status Updates**: Track booking status (Pending, Confirmed, Completed, Cancelled, No-Show)

#### Communication & Engagement

- **In-app Messaging**: Secure messaging with healthcare providers within booking context
- **Notifications System**: Real-time notifications for booking updates, messages, and reminders
- **Review System**: Leave reviews and ratings for completed sessions
- **Review Management**: Edit existing reviews within allowed timeframe
- **View Provider Reviews**: Read reviews and replies from other patients

#### Prescriptions

- **Digital Prescriptions**: Receive certified digital prescriptions from authorized healthcare providers
- **Prescription History**: Access complete prescription history
- **PDF Download**: Download prescription PDFs with QR codes for verification
- **Prescription Details**: View medication details, dosages, frequency, and duration
- **Public Verification**: Verify prescription authenticity using verification codes

### 🏥 Resource Person (Healthcare Provider) Features

#### Profile & Credentials

- **Professional Profile**: Manage comprehensive professional profiles
- **Qualifications Management**: Upload and manage educational qualifications
- **Certifications**: Add and display professional certifications and licenses
- **Prescription Authorization**: License verification for prescription-writing privileges
- **Digital Signature**: Upload and manage digital signatures for prescriptions
- **Clinic Information**: Add clinic name and license numbers
- **Specialization Tags**: Tag expertise areas for better discoverability
- **Language Support**: Specify languages spoken

#### Service Management

- **Service Programs**: Create and manage multiple service offerings
- **Pricing Control**: Set custom pricing for each service
- **Duration Settings**: Define session durations (30, 45, 60, 90 minutes)
- **Service Categories**: Categorize services (e.g., Individual Therapy, Couple Counseling)
- **Service Visibility**: Control service availability and public visibility
- **Delivery Mode**: Set delivery mode (Online, In-Person, or Both)

#### Scheduling & Availability

- **Availability Slots**: Set recurring weekly availability schedules
- **Multiple Time Slots**: Configure multiple time slots per day
- **Exception Management**: Add specific date exceptions (holidays, time off)
- **Calendar Integration**: Google Calendar OAuth integration for automatic sync
- **Automatic Blocking**: Automatic calendar blocking for confirmed bookings
- **Timezone Support**: Timezone-aware scheduling

#### Appointment Management

- **Booking Dashboard**: View and manage all appointment requests
- **Status Management**: Update booking status (Confirm, Complete, Mark No-Show)
- **Patient Information**: Access patient profiles and booking history
- **Session Notes**: Add private notes to bookings
- **Google Meet Integration**: Automatic video conference link generation for online sessions
- **Calendar Events**: Automatic Google Calendar event creation and updates
- **Booking Filters**: Filter by status, date range, and patient

#### Prescription System

- **Create Prescriptions**: Issue digital prescriptions for completed sessions only
- **Medication Management**: Add multiple medications with detailed instructions
- **Diagnosis Recording**: Document diagnosis and treatment notes
- **Follow-up Instructions**: Provide follow-up care instructions
- **Dosage Details**: Specify dosage, frequency, and duration for each medication
- **Expiration Dates**: Set prescription expiration dates
- **Prescription Revocation**: Revoke prescriptions when necessary
- **PDF Generation**: Automatic PDF generation with digital signature and QR codes
- **Prescription History**: View all issued prescriptions
- **Authorization Check**: System validates prescription authorization before allowing creation

#### Reviews & Feedback

- **Review Dashboard**: View all patient reviews
- **Reply to Reviews**: Respond to patient feedback publicly
- **Rating Analytics**: Monitor average ratings and review trends
- **Review Notifications**: Receive notifications for new reviews

#### Financial Management

- **Earnings Dashboard**: Track total earnings and completed sessions
- **Payment History**: View detailed payment transactions
- **Commission Transparency**: View platform commission breakdown
- **Payout Tracking**: Monitor payout schedules and history
- **Bank Account Management**: Manage payout bank account details

### 🔧 Admin Features

#### User Management

- **User Directory**: View and manage all users (patients, providers, admins)
- **User Details**: Access comprehensive user profiles and activity
- **Account Control**: Activate/deactivate user accounts
- **Role Management**: Manage user roles and permissions
- **User Search**: Advanced search and filtering

#### Verification System

- **Provider Verification Queue**: Review and approve resource person registrations
- **Document Review**: Examine submitted qualifications and certifications
- **Approval/Rejection**: Approve or reject provider applications with feedback
- **Verification Status Tracking**: Monitor verification statuses across all stages
- **Document Validation**: Verify educational qualifications, licenses, and certifications

#### Booking Oversight

- **All Bookings View**: Monitor all platform bookings
- **Booking Details**: Access complete booking information
- **Status Monitoring**: Track booking statuses and issues
- **Intervention Capability**: Handle booking disputes
- **Booking Analytics**: View booking trends and statistics

#### Payment Management

- **Payment Dashboard**: Monitor all payment transactions
- **Payment Status Tracking**: View payment statuses and failures
- **Refund Management**: Process and track refunds
- **Commission Reports**: View platform commission earnings
- **Financial Analytics**: Analyze revenue and transaction trends
- **Payment Filtering**: Filter by status, date, amount, and user

#### Review Moderation

- **Review Queue**: Monitor all user reviews
- **Content Moderation**: Review flagged or reported content
- **Publish/Hide**: Control review visibility
- **Delete Reviews**: Remove inappropriate content
- **Reply Management**: Moderate replies to reviews
- **Review Analytics**: Track review trends and ratings

#### Reports & Moderation

- **Report Dashboard**: View and manage user reports
- **Report Categories**: Handle different types of reports (User, Service, Content)
- **Investigation Tools**: Access reported content and user history
- **Resolution Tracking**: Mark reports as resolved or dismissed
- **Action History**: Track moderation actions taken

#### Platform Feedback

- **Feedback Dashboard**: View user feedback and suggestions
- **Category Filtering**: Filter by feedback type (Bug, Feature Request, Improvement, Complaint, Other)
- **Status Management**: Mark feedback as pending, in review, or resolved
- **Priority Setting**: Prioritize feedback items
- **Response System**: Respond to user feedback

#### Platform Settings

- **System Configuration**: Manage platform-wide settings
- **Commission Rates**: Configure platform commission percentages
- **Cancellation Policy**: Set cancellation and refund rules
- **Email Templates**: Customize notification email templates
- **Feature Toggles**: Enable/disable platform features
- **Site Information**: Manage site name, description, and contact info

#### Analytics & Reports

- **Platform Analytics**: View comprehensive platform statistics
- **User Metrics**: Track user registration and activity
- **Booking Analytics**: Monitor booking trends and completion rates
- **Revenue Reports**: Analyze financial performance
- **Provider Performance**: Track provider ratings and activity
- **Export Capabilities**: Export data for external analysis (CSV, Excel)

### 💳 Payment Processing

- **Stripe Integration**: Secure payment processing via Stripe Payment Intent API
- **Payment Intent API**: PCI-compliant payment handling with SCA support
- **Card Payments**: Support for all major credit and debit cards
- **Automatic Commission**: Automatic platform commission calculation (configurable %)
- **Refund Processing**: Automated refund handling for cancellations
- **Cancellation Policy**: 
  - Full refund if cancelled 24+ hours before appointment
  - No refund for cancellations within 24 hours
- **Payment History**: Complete transaction history for users
- **Payment Notifications**: Email notifications for payment events
- **Webhook Handling**: Secure Stripe webhook processing for payment status updates
- **Failed Payment Handling**: Automatic retry and notification for failed payments
- **Payment Status Tracking**: Real-time payment status updates (Pending, Paid, Failed, Refunded)

### 📅 Calendar & Scheduling

- **Google Calendar Integration**: Two-way sync with Google Calendar
- **OAuth Authentication**: Secure Google account connection via OAuth 2.0
- **Automatic Event Creation**: Calendar events created for confirmed bookings
- **Event Updates**: Automatic updates when bookings are rescheduled
- **Event Deletion**: Automatic cleanup when bookings are cancelled
- **Google Meet Links**: Automatic video conference link generation for online sessions
- **Calendar Sync**: Real-time synchronization with Google Calendar
- **Event Details**: Complete booking information in calendar events
- **Multiple Calendar Support**: Support for primary calendar sync
- **Timezone Handling**: Automatic timezone conversion

### 💊 Prescription System

#### For Healthcare Providers

- **Authorization Control**: Only authorized providers with verified licenses can prescribe
- **Digital Signatures**: Certified prescriptions with uploaded digital signatures
- **Medication Management**: Add multiple medications per prescription
- **Dosage Instructions**: Detailed dosage, frequency, and duration for each medication
- **Diagnosis Documentation**: Record diagnosis and treatment notes
- **Follow-up Instructions**: Provide aftercare and follow-up instructions
- **Expiration Management**: Set and track prescription expiration dates
- **Revocation Capability**: Revoke prescriptions when necessary with status tracking
- **Session Linking**: Prescriptions linked to completed booking sessions
- **Prescription Templates**: Quick medication entry with structured data

#### For Patients

- **Prescription Access**: View all prescriptions from patient dashboard
- **PDF Download**: Download prescription PDFs with security features
- **Prescription Details**: Complete medication and dosage information
- **Doctor Information**: License number, clinic name, and digital signature
- **Verification Code**: Unique code for public verification
- **Prescription Status**: Track status (Issued, Expired, Revoked)
- **Medication List**: Clear list of all prescribed medications

#### Security & Verification

- **Unique Prescription Codes**: Auto-generated prescription codes (e.g., MC-2025-000123)
- **Verification Codes**: Separate unique codes for public verification
- **QR Code Generation**: QR codes on PDF for quick verification
- **Public Verification Portal**: Anyone can verify prescription authenticity
- **Verification Status**: Shows valid, expired, or revoked status
- **Tamper Detection**: Verification system detects unauthorized changes
- **License Validation**: Doctor license information validated and displayed
- **PDF Security**: Secure PDF generation with watermarks
- **Background Processing**: Async PDF generation via queue jobs

### 📧 Notification System

- **Email Notifications**: Automated email notifications for key events via Mailtrap/SMTP
- **In-app Notifications**: Real-time in-app notification center
- **Notification Badge**: Unread notification count display
- **Mark as Read**: Mark individual or all notifications as read
- **Notification History**: Access complete notification history

**Notification Types:**

- Booking confirmations
- Booking reminders (24 hours before)
- Rescheduling notifications
- Cancellation alerts
- Payment confirmations
- Payment failure alerts
- Refund confirmations
- Prescription ready notifications
- Review reminders (sent after booking completion)
- Message alerts
- Account verification emails
- Password reset emails
- Provider verification status updates

### ⭐ Review & Rating System

- **5-Star Ratings**: Standard star rating system (1-5 stars)
- **Written Reviews**: Detailed written feedback
- **Review Timing**: Reviews available only after session completion
- **Review Editing**: Edit reviews within specified timeframe
- **Provider Responses**: Providers can reply to reviews publicly
- **Review Moderation**: Admin approval and moderation
- **Review Display**: Public display on provider profiles
- **Rating Calculation**: Automatic average rating calculation
- **Review Reminders**: Automated reminders to leave reviews after completed sessions
- **Review Status**: Pending, Published, Hidden status management
- **Review Sorting**: Sort by date, rating, or relevance

### 🔔 Event System

- **Booking Events**: 
  - `BookingCompleted` event for triggering follow-up actions
- **Event Listeners**: 
  - `SendReviewReminder` listener for automated review request emails
- **Observer Pattern**: 
  - `BookingObserver` for Google Calendar integration
  - Automatic calendar event creation/update/deletion
- **Queue Support**: Background job processing for long-running tasks
- **Job Retry**: Automatic retry for failed jobs

### 🛡️ Security Features

- **CSRF Protection**: Laravel CSRF protection on all forms
- **Policy Authorization**: Comprehensive policy-based authorization for all resources
- **Middleware Protection**: Role-based middleware for route protection
- **Secure File Storage**: Encrypted storage for sensitive documents
- **API Rate Limiting**: Throttling on sensitive endpoints (6 requests/minute for verification)
- **Webhook Verification**: Stripe webhook signature verification
- **SQL Injection Prevention**: Eloquent ORM protection
- **XSS Protection**: Blade template automatic escaping
- **Password Hashing**: Bcrypt password hashing
- **Email Verification**: Required email verification for new users
- **Signed URLs**: Signed URLs for email verification
- **Session Security**: Secure session management

### 📱 Responsive Design

- **Mobile-first**: Fully responsive design that works on all devices
- **Tailwind CSS**: Modern utility-first CSS framework
- **Flowbite Components**: Pre-built UI components
- **Dark Mode Ready**: Architecture supports dark mode implementation
- **Accessibility**: ARIA labels and semantic HTML
- **Touch-friendly**: Large touch targets for mobile devices

## Technical Stack

### Backend

- **Framework**: Laravel 12.x (PHP 8.2+)
- **Database**: PostgreSQL (primary) / MySQL / SQLite (development)
- **Authentication**: Laravel built-in authentication with multi-guard support
- **Queue**: Database queue driver (Redis recommended for production)
- **Cache**: Database/Redis cache driver
- **Storage**: Local file storage (S3-compatible for production)
- **Session**: Database-backed sessions
- **Logging**: Monolog with daily rotation

### Frontend

- **CSS Framework**: Tailwind CSS 4.0 with Flowbite 4.0
- **JavaScript**: Vanilla JS with ES6+ features
- **HTTP Client**: Axios 1.11 for AJAX requests
- **Build Tool**: Vite 7.0 with HMR support
- **Icons**: Inline SVGs for icons
- **Forms**: Standard HTML5 forms with Blade templates

### Third-party Integrations

- **Payment Processing**: Stripe API (stripe/stripe-php v19.0)
  - Payment Intents API
  - Webhooks for event handling
  - Customer management
  - Refund processing
- **Calendar Sync**: Google Calendar API (google/apiclient v2.19)
  - OAuth 2.0 authentication
  - Calendar event management
  - Google Meet link generation
- **PDF Generation**: DomPDF (barryvdh/laravel-dompdf v3.1)
  - Prescription PDFs with QR codes
  - Custom templates
- **Email Service**: Mailtrap PHP SDK (railsware/mailtrap-php v3.9) / SMTP
  - Transactional emails
  - Email verification
  - Notification emails
- **Video Conferencing**: Google Meet (via Google Calendar API)

### Development Tools

- **Package Manager**: Composer 2.x, npm/yarn
- **Asset Bundler**: Vite 7.0 with Laravel plugin
- **Code Quality**: Laravel Pint 1.24 (PHP CS Fixer)
- **Testing**: PHPUnit 11.5 for unit/feature tests
- **End-to-End Testing**: Playwright 1.57 for E2E browser testing
- **Debugging**: 
  - Laravel Pail 1.2 for real-time log viewing
  - Laravel Debugbar (optional)
- **IDE Support**: 
  - Laravel IDE Helper 3.6 for autocomplete
  - PHPDoc generation
- **Development Server**: Laravel Boost 1.8 for hot reload
- **HTTP Client**: Symfony HTTP Client 8.0 for API requests

## System Architecture

### Database Models

**Core Models:**

- **User**: Base user model with multi-role support (Patient, Resource Person, Admin)
- **PatientProfile**: Extended patient information (age_range, main_concerns, languages, timezone)
- **ResourcePersonProfile**: Healthcare provider details with verification system
  - Includes: bio, specializations, years of experience, license info
  - Verification status tracking
  - Prescription authorization flag

**Service & Booking Models:**

- **ServiceProgram**: Service offerings with delivery modes, pricing, duration
- **AvailabilitySlot**: Provider weekly recurring availability schedules
- **AvailabilityException**: Date-specific exceptions (holidays, time off)
- **Booking**: Appointment bookings with status tracking
- **BookingReschedule**: Complete rescheduling history

**Payment Models:**

- **Payment**: Payment transactions via Stripe
  - Stripe payment intent ID
  - Amount, commission, provider earnings
  - Payment status tracking
- **BankAccount**: Provider bank details for payouts

**Prescription Models:**

- **Prescription**: Digital prescriptions with QR codes
  - Prescription code, verification code
  - Diagnosis, follow-up instructions
  - PDF path, status, expiration
- **PrescriptionItem**: Individual prescription medications
  - Medication name, dosage, frequency, duration, instructions

**Review & Communication Models:**

- **Review**: Session reviews with 5-star ratings and written feedback
- **ReviewReply**: Provider responses to reviews
- **Message**: In-app messaging system between patients and providers
- **Notification**: User notifications with read status

**Calendar Integration Models:**

- **CalendarEvent**: Google Calendar event tracking
- **GoogleAccount**: Google OAuth tokens and refresh tokens

**Credential & Verification Models:**

- **Certificate**: Provider certifications (legacy)
- **Certification**: Provider certifications (current)
- **EducationalQualification**: Educational credentials (degrees, universities)
- **ProfessionalQualification**: Professional credentials
- **Qualification**: Provider qualifications (legacy)
- **VerificationDocument**: Uploaded verification documents
  - Document type, path, status
  - Admin review notes

**Taxonomy Models:**

- **Language**: Provider language support (many-to-many)
- **Specialization**: Provider specializations (many-to-many)

**Administrative Models:**

- **Report**: User-generated reports for moderation
- **PlatformFeedback**: User feedback and feature requests
- **PlatformSetting**: System-wide configuration settings
  - Commission rates
  - Cancellation policies
  - Site information

### Key Enums

- **UserRole**: Patient, Resource Person, Admin
- **BookingStatus**: Pending, Confirmed, Completed, Cancelled, No-Show
- **VerificationStatus**: 
  - Pending Profile
  - Pending Documents
  - Pending Admin Review
  - Verified
  - Rejected
- **ReviewStatus**: Pending, Published, Hidden
- **FeedbackCategory**: Bug, Feature Request, Improvement, Complaint, Other
- **FeedbackStatus**: Pending, In Review, Resolved
- **DeliveryMode**: Online, In Person, Both
- **DocumentType**: ID Card, License, Diploma, Certificate, Other
- **DocumentStatus**: Pending, Approved, Rejected
- **Permission**: Comprehensive permission system for authorization

### Background Jobs

- **GenerateGoogleMeetLink**: 
  - Creates Google Meet links for confirmed bookings
  - Triggered automatically when booking is confirmed
  - Retries on failure
- **GeneratePrescriptionPdf**: 
  - Generates PDF documents for prescriptions
  - Includes QR codes for verification
  - Stores PDF in secure storage
  - Notifies patient when complete

### Scheduled Commands

- **prescriptions:expire**: 
  - Daily check for expired prescriptions
  - Updates prescription status to 'expired'
  - Configurable in `schedule-config.php`

### Observers

- **BookingObserver**:
  - Handles Google Calendar integration
  - Creates calendar events on booking confirmation
  - Updates events on reschedule
  - Deletes events on cancellation

### Policies

- **BookingPolicy**: Authorization for booking actions
- **PrescriptionPolicy**: Authorization for prescription access
- **ReviewPolicy**: Authorization for review management
- **MessagePolicy**: Authorization for messaging
- And more comprehensive policies for all models

## Installation

### Prerequisites

- PHP 8.2 or higher
- Composer 2.x
- Node.js 18+ and npm
- PostgreSQL 14+ (or MySQL 8.0+)
- Git

### Step 1: Clone the Repository

```bash
git clone https://github.com/your-org/openarms-platform.git
cd openarms-platform
```

### Step 2: Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install
```

### Step 3: Environment Configuration

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Step 4: Database Setup

Edit `.env` file with your database credentials:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=openarms
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

Run migrations:

```bash
php artisan migrate
```

### Step 5: Storage Setup

```bash
# Create symbolic link for storage
php artisan storage:link
```

## Configuration

### Stripe Configuration

Add your Stripe credentials to `.env`:

```env
STRIPE_KEY=pk_test_...
STRIPE_SECRET=sk_test_...
STRIPE_WEBHOOK_SECRET=whsec_...

# Platform commission rate (percentage)
PLATFORM_COMMISSION_RATE=15
```

Set up Stripe webhook endpoint: `https://yourdomain.com/payment/webhook`

Webhook events to listen for:
- `payment_intent.succeeded`
- `payment_intent.payment_failed`
- `charge.refunded`

### Google Calendar Configuration

Add Google OAuth credentials to `.env`:

```env
GOOGLE_CLIENT_ID=your_client_id
GOOGLE_CLIENT_SECRET=your_client_secret
GOOGLE_REDIRECT_URI=https://yourdomain.com/resource-person/google/callback
```

Enable Google Calendar API in Google Cloud Console and create OAuth 2.0 credentials.

### Email Configuration

Configure your email service in `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@openarms.com
MAIL_FROM_NAME="OpenArms"
```

For production, use a service like SendGrid, Mailgun, or AWS SES.

### Queue Configuration

For production, configure Redis for queues:

```env
QUEUE_CONNECTION=redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

### Session Configuration

```env
SESSION_DRIVER=database
SESSION_LIFETIME=120
```

## Running the Application

### Development

#### Option 1: Quick Start (All services)

```bash
# Start Laravel server, queue worker, and Vite dev server
composer run dev
```

This command runs:
- Laravel development server on `http://localhost:8000`
- Queue worker for background jobs
- Vite dev server for hot module replacement

#### Option 2: Individual Services

```bash
# Terminal 1: Start Laravel server
php artisan serve

# Terminal 2: Start queue worker
php artisan queue:listen --tries=1

# Terminal 3: Start Vite dev server
npm run dev
```

### Production

```bash
# Build frontend assets
npm run build

# Run migrations
php artisan migrate --force

# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Start queue worker (use supervisor in production)
php artisan queue:work --tries=3 --timeout=90

# Optimize application
php artisan optimize
```

### Production Deployment Checklist

- [ ] Set `APP_ENV=production` and `APP_DEBUG=false`
- [ ] Generate production `APP_KEY`
- [ ] Configure production database
- [ ] Set up Redis for cache and queues
- [ ] Configure production email service
- [ ] Add Stripe production keys
- [ ] Set up Google OAuth production credentials
- [ ] Configure file storage (S3 recommended)
- [ ] Set up SSL certificate (HTTPS required)
- [ ] Configure supervisor for queue workers
- [ ] Set up scheduled tasks (cron)
- [ ] Configure backup system
- [ ] Set up monitoring and logging

## Testing

### Database Seeding

```bash
# Seed all data
php artisan db:seed

# Seed specific seeder
php artisan db:seed --class=UserSeeder

# For E2E testing
php artisan db:seed --class=E2ETestSeeder
```

### Unit & Feature Tests

```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Feature

# Run with coverage
php artisan test --coverage
```

### End-to-End Tests (Playwright)

```bash
# Install Playwright browsers (first time only)
npx playwright install

# Run all E2E tests
npm run e2e

# Run with UI mode (interactive)
npm run e2e:ui

# Run in debug mode
npm run e2e:debug

# View HTML test report
npm run e2e:report

# Run specific test file
npx playwright test tests/e2e/booking.spec.ts
```

### Test Users (Seeded Data)

After seeding, you can log in with these accounts:

**Admin:**
- Email: admin@openarms.com
- Password: password

**Healthcare Provider (Verified):**
- Email: doctor@openarms.com
- Password: password

**Patient:**
- Email: patient@openarms.com
- Password: password

## Project Structure

```
├── app/
│   ├── Console/Commands/      # Artisan commands
│   ├── Enums/                # Enum classes
│   ├── Events/               # Event classes
│   ├── Http/
│   │   ├── Controllers/      # Controllers
│   │   ├── Middleware/       # Middleware
│   │   └── Requests/         # Form requests
│   ├── Jobs/                 # Queue jobs
│   ├── Listeners/            # Event listeners
│   ├── Models/               # Eloquent models
│   ├── Notifications/        # Notification classes
│   ├── Observers/            # Model observers
│   ├── Policies/             # Authorization policies
│   ├── Providers/            # Service providers
│   ├── Services/             # Service classes
│   └── Support/              # Helper functions
├── config/                   # Configuration files
├── database/
│   ├── factories/            # Model factories
│   ├── migrations/           # Database migrations
│   └── seeders/              # Database seeders
├── public/                   # Public assets
├── resources/
│   ├── css/                  # CSS files
│   ├── js/                   # JavaScript files
│   └── views/                # Blade templates
├── routes/
│   ├── console.php           # Console routes
│   └── web.php               # Web routes
├── storage/                  # File storage
├── tests/                    # Tests
│   ├── e2e/                  # Playwright E2E tests
│   ├── Feature/              # Feature tests
│   └── Unit/                 # Unit tests
└── vendor/                   # Composer dependencies
```

## API Documentation

This application uses traditional server-side rendering with Blade templates. There is no REST API exposed at this time. All interactions happen through form submissions and page navigation.

## Contributing

Contributions are welcome! Please follow these guidelines:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

### Code Style

- Follow PSR-12 coding standards
- Run Laravel Pint before committing: `./vendor/bin/pint`
- Write tests for new features
- Update documentation as needed

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## Support

For support, please email support@openarms.com or create an issue in the GitHub repository.

## Acknowledgments

- Laravel Framework
- Tailwind CSS
- Flowbite UI Components
- Stripe Payment Processing
- Google Calendar API
- All open-source contributors

---

**Built with ❤️ using Laravel 12**
