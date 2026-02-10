# OpenArms

## Mental Health Consultation Platform

A comprehensive online mental health consultation platform connecting patients with licensed mental health professionals.

## Overview

OpenArms is a full-featured healthcare consultation platform built with Laravel 12 that enables seamless online mental health services. The system facilitates appointment booking, secure payment processing, video consultations, digital prescriptions, and comprehensive patient-provider communication.

## Core Features

### 🔐 User Management & Authentication

- **Multi-role System**: Three distinct user roles (Patient, Resource Person/Healthcare Provider, Admin)
- **Email Verification**: Secure email verification for all new registrations
- **Password Reset**: Secure password recovery via email
- **Profile Management**: Comprehensive profile editing for all user types
- **Account Status Management**: Admin control over user account activation/deactivation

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

#### Service Management

- **Service Programs**: Create and manage multiple service offerings
- **Pricing Control**: Set custom pricing for each service
- **Duration Settings**: Define session durations
- **Service Categories**: Categorize services (e.g., Individual Therapy, Couple Counseling)
- **Service Visibility**: Control service availability

#### Scheduling & Availability

- **Availability Slots**: Set recurring weekly availability schedules
- **Multiple Time Slots**: Configure multiple time slots per day
- **Exception Management**: Add specific date exceptions (holidays, time off)
- **Calendar Integration**: Google Calendar sync for appointments
- **Automatic Blocking**: Automatic calendar blocking for confirmed bookings

#### Appointment Management

- **Booking Dashboard**: View and manage all appointment requests
- **Status Management**: Update booking status (Confirm, Complete, Mark No-Show)
- **Patient Information**: Access patient profiles and booking history
- **Session Notes**: Add private notes to bookings
- **Google Meet Integration**: Automatic video conference link generation
- **Calendar Events**: Automatic Google Calendar event creation and updates

#### Prescription System

- **Create Prescriptions**: Issue digital prescriptions for completed sessions
- **Medication Management**: Add multiple medications with detailed instructions
- **Diagnosis Recording**: Document diagnosis and treatment notes
- **Follow-up Instructions**: Provide follow-up care instructions
- **Expiration Dates**: Set prescription expiration dates
- **Prescription Revocation**: Revoke prescriptions when necessary
- **PDF Generation**: Automatic PDF generation with digital signature and QR codes
- **Prescription History**: View all issued prescriptions

#### Reviews & Feedback

- **Review Dashboard**: View all patient reviews
- **Reply to Reviews**: Respond to patient feedback
- **Rating Analytics**: Monitor average ratings and review trends

#### Financial Management

- **Earnings Dashboard**: Track total earnings and completed sessions
- **Payment History**: View detailed payment transactions
- **Commission Transparency**: View platform commission breakdown
- **Payout Tracking**: Monitor payout schedules and history

### 🔧 Admin Features

#### User Management

- **User Directory**: View and manage all users (patients, providers, admins)
- **User Details**: Access comprehensive user profiles and activity
- **Account Control**: Activate/deactivate user accounts
- **Role Management**: Manage user roles and permissions

#### Verification System

- **Provider Verification Queue**: Review and approve resource person registrations
- **Document Review**: Examine submitted qualifications and certifications
- **Approval/Rejection**: Approve or reject provider applications with feedback
- **Verification Status Tracking**: Monitor verification statuses

#### Booking Oversight

- **All Bookings View**: Monitor all platform bookings
- **Booking Details**: Access complete booking information
- **Status Monitoring**: Track booking statuses and issues
- **Intervention Capability**: Handle booking disputes

#### Payment Management

- **Payment Dashboard**: Monitor all payment transactions
- **Payment Status Tracking**: View payment statuses and failures
- **Refund Management**: Process and track refunds
- **Commission Reports**: View platform commission earnings
- **Financial Analytics**: Analyze revenue and transaction trends

#### Review Moderation

- **Review Queue**: Monitor all user reviews
- **Content Moderation**: Review flagged or reported content
- **Publish/Hide**: Control review visibility
- **Delete Reviews**: Remove inappropriate content
- **Reply Management**: Moderate replies to reviews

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

#### Analytics & Reports

- **Platform Analytics**: View comprehensive platform statistics
- **User Metrics**: Track user registration and activity
- **Booking Analytics**: Monitor booking trends and completion rates
- **Revenue Reports**: Analyze financial performance
- **Provider Performance**: Track provider ratings and activity

### 💳 Payment Processing

- **Stripe Integration**: Secure payment processing via Stripe
- **Payment Intent API**: PCI-compliant payment handling
- **Automatic Commission**: Automatic platform commission calculation (configurable %)
- **Refund Processing**: Automated refund handling for cancellations
- **Payment History**: Complete transaction history for users
- **Payment Notifications**: Email notifications for payment events
- **Webhook Handling**: Secure Stripe webhook processing
- **Failed Payment Handling**: Automatic retry and notification for failed payments

### 📅 Calendar & Scheduling

- **Google Calendar Integration**: Two-way sync with Google Calendar
- **OAuth Authentication**: Secure Google account connection
- **Automatic Event Creation**: Calendar events created for confirmed bookings
- **Event Updates**: Automatic updates when bookings are rescheduled
- **Event Deletion**: Automatic cleanup when bookings are cancelled
- **Google Meet Links**: Automatic video conference link generation
- **Calendar Sync**: Real-time synchronization with Google Calendar

### 💊 Prescription System

#### For Healthcare Providers

- **Authorization Control**: Only authorized providers can prescribe
- **Digital Signatures**: Certified prescriptions with digital signatures
- **Medication Management**: Add multiple medications per prescription
- **Dosage Instructions**: Detailed dosage, frequency, and duration
- **Diagnosis Documentation**: Record diagnosis and treatment notes
- **Follow-up Instructions**: Provide aftercare instructions
- **Expiration Management**: Set and track prescription expiration dates
- **Revocation Capability**: Revoke prescriptions when necessary

#### For Patients

- **Prescription Access**: View all prescriptions from dashboard
- **PDF Download**: Download prescription PDFs with security features
- **Prescription Details**: Complete medication and dosage information
- **Doctor Information**: License number, clinic name, and signature
- **Verification Code**: Unique code for public verification

#### Security & Verification

- **Unique Prescription Codes**: Auto-generated prescription codes (e.g., MC-2025-000123)
- **QR Code Generation**: QR codes on PDF for quick verification
- **Public Verification Portal**: Anyone can verify prescription authenticity
- **Verification Status**: Shows valid, expired, or revoked status
- **Tamper Detection**: Verification system detects unauthorized changes
- **License Validation**: Doctor license information displayed

### 📧 Notification System

- **Email Notifications**: Automated email notifications for key events
- **In-app Notifications**: Real-time in-app notification center

- **Notification Types**:
    - Booking confirmations
    - Booking reminders
    - Rescheduling notifications
    - Cancellation alerts
    - Payment confirmations
    - Prescription ready notifications
    - Review reminders
    - Message alerts

- **Mark as Read**: Mark individual or all notifications as read
- **Notification History**: Access complete notification history

### ⭐ Review & Rating System

- **5-Star Ratings**: Standard star rating system
- **Written Reviews**: Detailed written feedback
- **Review Timing**: Reviews available after session completion
- **Review Editing**: Edit reviews within specified timeframe
- **Provider Responses**: Providers can reply to reviews
- **Review Moderation**: Admin approval and moderation
- **Review Display**: Public display on provider profiles
- **Rating Calculation**: Automatic average rating calculation
- **Review Reminders**: Automated reminders to leave reviews

### 🔔 Event System

- **Booking Events**: BookingCompleted event for triggering follow-up actions
- **Event Listeners**: SendReviewReminder listener for automated review requests
- **Observer Pattern**: BookingObserver for Google Calendar integration
- **Queue Support**: Background job processing for long-running tasks

### 🛡️ Security Features

- **CSRF Protection**: Laravel CSRF protection on all forms
- **Policy Authorization**: Comprehensive policy-based authorization
- **Middleware Protection**: Role-based middleware for route protection
- **Secure File Storage**: Encrypted storage for sensitive documents
- **API Rate Limiting**: Throttling on sensitive endpoints
- **Webhook Verification**: Stripe webhook signature verification
- **SQL Injection Prevention**: Eloquent ORM protection
- **XSS Protection**: Blade template escaping

## Technical Stack

### Backend

- **Framework**: Laravel 12.x (PHP 8.2+)
- **Database**: PostgreSQL (primary)
- **Authentication**: Laravel built-in authentication
- **Queue**: Database queue driver
- **Cache**: Database/Redis cache driver
- **Storage**: Local file storage

### Frontend

- **CSS Framework**: Tailwind CSS 4.0 with Flowbite 4.0
- **JavaScript**: Vanilla JS with Axios 1.11
- **Build Tool**: Vite 7.0
- **Icons**: Inline SVGs

### Third-party Integrations

- **Payment Processing**: Stripe API (v19.0)
- **Calendar Sync**: Google Calendar API (v2.18)
- **PDF Generation**: DomPDF (barryvdh/laravel-dompdf v3.1)
- **Email Service**: Mailtrap PHP SDK (v3.9) / SMTP
- **Video Conferencing**: Google Meet

### Development Tools

- **Package Manager**: Composer 2.x, npm
- **Asset Bundler**: Vite 7.0 with Laravel plugin
- **Code Quality**: Laravel Pint 1.24
- **Testing**: PHPUnit 11.5, Playwright 1.57 (E2E)
- **Debugging**: Laravel Pail 1.2
- **IDE Helper**: Laravel IDE Helper 3.6
- **Development Server**: Laravel Boost 1.8

## System Architecture

### Database Models

- **User**: Base user model with multi-role support
- **PatientProfile**: Extended patient information (age_range, main_concerns, languages, timezone)
- **ResourcePersonProfile**: Healthcare provider details with verification system
- **ServiceProgram**: Service offerings with delivery modes
- **AvailabilitySlot**: Provider availability schedules
- **AvailabilityException**: Date-specific exceptions
- **Booking**: Appointment bookings with status tracking
- **BookingReschedule**: Rescheduling history
- **Payment**: Payment transactions via Stripe
- **Prescription**: Digital prescriptions with QR codes
- **PrescriptionItem**: Prescription medications
- **Review**: Session reviews with status
- **ReviewReply**: Provider replies to reviews
- **Message**: In-app messaging system
- **Notification**: User notifications
- **CalendarEvent**: Google Calendar sync
- **GoogleAccount**: Google OAuth tokens
- **Certificate**: Provider certifications (legacy)
- **Certification**: Provider certifications (current)
- **EducationalQualification**: Educational credentials
- **ProfessionalQualification**: Professional credentials
- **Qualification**: Provider qualifications (legacy)
- **VerificationDocument**: Verification documents
- **Language**: Provider language support (pivot)
- **Specialization**: Provider specializations (pivot)
- **BankAccount**: Provider bank details for payouts
- **Report**: User-generated reports
- **PlatformFeedback**: User feedback
- **PlatformSetting**: System configuration

### Key Enums

- **UserRole**: Patient, Resource Person, Admin
- **BookingStatus**: Pending, Confirmed, Completed, Cancelled, No-Show
- **VerificationStatus**: Pending Profile, Pending Documents, Pending Admin Review, Verified, Rejected
- **ReviewStatus**: Pending, Published, Hidden
- **FeedbackCategory**: Bug, Feature Request, Improvement, Complaint, Other
- **FeedbackStatus**: Pending, In Review, Resolved
- **DeliveryMode**: Online, In Person, Both
- **DocumentType**: ID Card, License, Diploma, Certificate, Other
- **DocumentStatus**: Pending, Approved, Rejected

### Background Jobs

- **GenerateGoogleMeetLink**: Creates Google Meet links for confirmed bookings
- **GeneratePrescriptionPdf**: Generates PDF documents for prescriptions

### Scheduled Commands

- **prescriptions:expire**: Daily check for expired prescriptions

## Prerequisites

Before you begin, ensure you have the following installed:

- **PHP** 8.2 or higher
- **Composer** 2.x
- **Node.js** 18.x or higher and npm
- **PostgreSQL** 14 or higher
- **Git**

## Installation

### 1. Clone the Repository

```bash
git clone https://github.com/jithmapv/openarms-platform.git
cd openarms-platform
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install
```

### 3. Environment Configuration

```bash
# Copy the environment example file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Configure Environment Variables

Edit the `.env` file with your configuration:

#### Database Configuration
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=openarms
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

#### Application Settings
```env
APP_NAME="OpenArms"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
```

#### Email Configuration (Mailtrap)
```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@openarms.com
MAIL_FROM_NAME="${APP_NAME}"

MAILTRAP_API_KEY=your_mailtrap_api_key
```

#### Stripe Configuration
```env
STRIPE_PUBLISHABLE_KEY=your_stripe_publishable_key
STRIPE_SECRET_KEY=your_stripe_secret_key
STRIPE_WEBHOOK_SECRET=your_stripe_webhook_secret
```

#### Google Calendar & OAuth Configuration
```env
GOOGLE_CLIENT_ID=your_google_client_id
GOOGLE_CLIENT_SECRET=your_google_client_secret
GOOGLE_REDIRECT_URI=http://localhost:8000/resource-person/google/callback
GOOGLE_CALENDAR_ID=primary
```

### 5. Database Setup

```bash
# Run database migrations
php artisan migrate

# Seed the database with initial data (optional)
php artisan db:seed

# For E2E testing, seed test data
php artisan db:seed --class=E2ETestSeeder
```

### 6. Storage Setup

```bash
# Create symbolic link for storage
php artisan storage:link
```

### 7. Build Frontend Assets

```bash
# Build for production
npm run build

# OR run in development mode with hot reload
npm run dev
```

## Running the Application

### Quick Start (All Services)

```bash
# Start all services (Laravel server, queue worker, and Vite) in one command
composer run dev
```

This will start:
- Laravel development server on `http://localhost:8000`
- Queue worker for background jobs
- Vite development server with hot module replacement

### Manual Start (Separate Terminals)

If you prefer to run services separately:

```bash
# Terminal 1: Start Laravel server
php artisan serve

# Terminal 2: Start queue worker
php artisan queue:listen --tries=1

# Terminal 3: Start Vite dev server
npm run dev
```

### Accessing the Application

Open your browser and navigate to:
- **Frontend**: http://localhost:8000
- **Default Admin**: Create via seeder or register and update role in database

## Third-Party Service Setup

### Stripe Setup (Payment Processing)

1. Create a [Stripe account](https://stripe.com)
2. Get your API keys from the Stripe Dashboard
3. Set up webhook endpoint:
   - URL: `https://your-domain.com/stripe/webhook`
   - Events to listen to: `payment_intent.succeeded`, `payment_intent.payment_failed`, `charge.refunded`
4. Copy the webhook signing secret to `.env`

### Google Calendar Setup (Appointment Scheduling)

1. Go to [Google Cloud Console](https://console.cloud.google.com)
2. Create a new project or select an existing one
3. Enable the Google Calendar API
4. Create OAuth 2.0 credentials:
   - Application type: Web application
   - Authorized redirect URI: `http://localhost:8000/resource-person/google/callback`
5. Copy Client ID and Client Secret to `.env`

### Mailtrap Setup (Email Testing)

1. Create a [Mailtrap account](https://mailtrap.io)
2. Get SMTP credentials from your inbox
3. Copy credentials to `.env`
4. For API features, get API key from Account Settings

## Testing

### End-to-End Tests (Playwright)

```bash
# Run all E2E tests
npm run e2e

# Run with UI mode (interactive)
npm run e2e:ui

# Debug mode
npm run e2e:debug

# View HTML report
npm run e2e:report
```

### Unit and Feature Tests (PHPUnit)

```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Feature/BookingTest.php

# Run with coverage
php artisan test --coverage
```

### Code Quality

```bash
# Run Laravel Pint (code formatter)
./vendor/bin/pint

# Check code style without fixing
./vendor/bin/pint --test
```

## Scheduled Tasks

The application includes scheduled tasks that need to run periodically:

```bash
# Run scheduler (in production, set up as cron job)
php artisan schedule:work

# Or add to crontab:
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

### Scheduled Commands:
- `prescriptions:expire` - Checks and expires old prescriptions (runs daily)

## Deployment

### Production Checklist

1. Set environment to production:
   ```env
   APP_ENV=production
   APP_DEBUG=false
   ```

2. Optimize application:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   php artisan optimize
   ```

3. Set proper file permissions:
   ```bash
   chmod -R 755 storage bootstrap/cache
   ```

4. Configure queue worker as a system service (using Supervisor or similar)

5. Set up SSL certificate (Let's Encrypt recommended)

6. Configure proper database backups

7. Set up monitoring and logging

### Environment Variables for Production

Ensure all production environment variables are properly set, especially:
- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL` (your production domain)
- Valid Stripe keys (not test keys)
- Production database credentials
- Production email service credentials

## Troubleshooting

### Common Issues

**Issue**: Queue jobs not processing
```bash
# Solution: Ensure queue worker is running
php artisan queue:listen --tries=1
```

**Issue**: Google Calendar not syncing
```bash
# Solution: Clear cache and re-authenticate
php artisan cache:clear
# Then re-connect Google account in the application
```

**Issue**: Frontend assets not loading
```bash
# Solution: Rebuild assets
npm run build
php artisan optimize:clear
```

**Issue**: Database connection failed
```bash
# Solution: Check PostgreSQL is running and credentials are correct
php artisan migrate:status
```

**Issue**: Permission denied errors
```bash
# Solution: Fix storage permissions
chmod -R 755 storage bootstrap/cache
```

### Debug Mode

To enable detailed error messages during development:

```env
APP_DEBUG=true
LOG_LEVEL=debug
```

Use Laravel Pail for real-time log monitoring:
```bash
php artisan pail
```

## Contributing

We welcome contributions! Please follow these guidelines:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

### Code Style

- Follow PSR-12 coding standard for PHP
- Use Laravel Pint for code formatting: `./vendor/bin/pint`
- Write meaningful commit messages
- Add tests for new features
- Update documentation as needed

## Security

### Reporting Security Vulnerabilities

If you discover a security vulnerability, please email security@openarms.com instead of using the issue tracker.

### Security Features

- CSRF protection on all forms
- SQL injection prevention via Eloquent ORM
- XSS protection via Blade templating
- Password hashing with bcrypt
- Rate limiting on sensitive endpoints
- Webhook signature verification
- Policy-based authorization

## License

This project is open-source and available under the [MIT License](LICENSE).

## Support & Contact

- **Issues**: [GitHub Issues](https://github.com/jithmapv/openarms-platform/issues)
- **Discussions**: [GitHub Discussions](https://github.com/jithmapv/openarms-platform/discussions)
- **Email**: support@openarms.com

## Acknowledgments

- Built with [Laravel](https://laravel.com)
- UI powered by [Tailwind CSS](https://tailwindcss.com) and [Flowbite](https://flowbite.com)
- Payment processing by [Stripe](https://stripe.com)
- Calendar integration with [Google Calendar API](https://developers.google.com/calendar)

## Project Status

🚀 Active Development - This project is actively maintained and developed.

---

**Made with ❤️ for better mental health care**
