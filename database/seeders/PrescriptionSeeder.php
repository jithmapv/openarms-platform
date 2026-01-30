<?php

namespace Database\Seeders;

use App\Enums\BookingStatus;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\PatientProfile;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\ResourcePersonProfile;
use App\Models\ServiceProgram;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PrescriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Find or create a patient
        $patient = User::where('role', UserRole::PATIENT)->first();
        if (!$patient) {
            $patient = User::create([
                'name' => 'John Doe',
                'email' => 'patient@example.com',
                'password' => bcrypt('password'),
                'role' => UserRole::PATIENT,
                'email_verified_at' => now(),
            ]);

            PatientProfile::create([
                'user_id' => $patient->id,
                'age_range' => '25-34',
                'main_concerns' => ['Anxiety', 'Stress'],
                'languages' => ['English'],
                'timezone' => 'UTC',
                'preferred_language' => 'English',
                'main_concern' => 'Anxiety',
                'emergency_contact_name' => 'Jane Doe',
                'emergency_contact_phone' => '+1234567890',
                'profile_completed' => true,
            ]);
        }

        // Find or create a doctor/resource person
        $doctor = User::where('role', UserRole::RESOURCE_PERSON)->first();
        if (!$doctor) {
            $doctor = User::create([
                'name' => 'Dr. Sarah Smith',
                'email' => 'doctor@example.com',
                'password' => bcrypt('password'),
                'role' => UserRole::RESOURCE_PERSON,
                'email_verified_at' => now(),
            ]);

            ResourcePersonProfile::create([
                'user_id' => $doctor->id,
                'bio' => 'Experienced mental health professional',
                'modalities' => ['CBT', 'Psychotherapy'],
                'languages' => ['English'],
                'years_experience' => 10,
                'verification_status' => \App\Enums\VerificationStatus::VERIFIED,
                'verified_at' => now(),
                'hourly_rate' => 100.00,
                'currency' => 'USD',
                'delivery_mode' => \App\Enums\DeliveryMode::BOTH,
                'can_prescribe' => true,
                'license_number' => 'MED-12345',
                'clinic_name' => 'MindCare Clinic',
            ]);
        }

        // Find or create a service program
        $serviceProgram = ServiceProgram::first();
        if (!$serviceProgram) {
            $serviceProgram = ServiceProgram::create([
                'resource_person_id' => $doctor->id,
                'title' => 'Mental Health Consultation',
                'description' => 'One-on-one consultation with a mental health professional',
                'duration_minutes' => 60,
                'price' => 100.00,
                'currency' => 'USD',
                'delivery_mode' => \App\Enums\DeliveryMode::BOTH,
                'is_active' => true,
            ]);
        }

        DB::transaction(function () use ($patient, $doctor, $serviceProgram) {
            // Create a completed booking
            $booking = Booking::create([
                'patient_id' => $patient->id,
                'resource_person_id' => $doctor->id,
                'service_program_id' => $serviceProgram->id,
                'scheduled_at' => now()->subDays(1),
                'status' => BookingStatus::COMPLETED,
                'patient_notes' => 'Need help with anxiety management',
                'resource_person_notes' => 'Patient shows signs of generalized anxiety disorder',
            ]);

            // Create prescription
            $prescription = Prescription::create([
                'booking_id' => $booking->id,
                'patient_id' => $patient->id,
                'resource_person_id' => $doctor->id,
                'data' => [
                    'diagnosis' => 'Generalized Anxiety Disorder (GAD)',
                    'symptoms' => ['Persistent worry', 'Restlessness', 'Sleep disturbances'],
                    'additional_notes' => 'Follow up in 2 weeks. Monitor side effects.',
                ],
                'status' => 'issued',
                'issued_at' => now(),
                'expires_at' => now()->addMonths(3),
            ]);

            // Create prescription items (medications)
            $medications = [
                [
                    'drug_name' => 'Sertraline (Zoloft)',
                    'dosage' => '50mg',
                    'frequency' => 'Once daily',
                    'duration' => '30 days',
                    'notes' => 'Take in the morning with food. May cause drowsiness initially.',
                ],
                [
                    'drug_name' => 'Hydroxyzine',
                    'dosage' => '25mg',
                    'frequency' => 'As needed',
                    'duration' => '30 days',
                    'notes' => 'For acute anxiety episodes. Do not exceed 3 times daily.',
                ],
                [
                    'drug_name' => 'Melatonin',
                    'dosage' => '3mg',
                    'frequency' => 'Once at bedtime',
                    'duration' => '30 days',
                    'notes' => 'For sleep support. Take 30 minutes before bed.',
                ],
            ];

            foreach ($medications as $medication) {
                PrescriptionItem::create([
                    'prescription_id' => $prescription->id,
                    ...$medication,
                ]);
            }

            $this->command->info('✓ Created prescription: ' . $prescription->prescription_code);
            $this->command->info('  Patient: ' . $patient->name . ' (' . $patient->email . ')');
            $this->command->info('  Doctor: ' . $doctor->name . ' (' . $doctor->email . ')');
            $this->command->info('  Medications: ' . count($medications));
        });
    }
}
