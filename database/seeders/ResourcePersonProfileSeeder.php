<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ResourcePersonProfile;
use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Enums\DeliveryMode;
use Illuminate\Database\Seeder;

class ResourcePersonProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $resourcePersons = User::where('role', UserRole::RESOURCE_PERSON)->get();

        $profiles = [
            [
                'bio' => 'Specializing in cognitive behavioral therapy and mindfulness-based interventions. Over 12 years of experience helping individuals overcome anxiety, depression, and trauma. Committed to providing compassionate, evidence-based care in a supportive environment.',
                'modalities' => ['Cognitive Behavioral Therapy', 'Mindfulness-Based Therapy', 'Trauma-Informed Care'],
                'years_experience' => 12,
                'languages' => ['English', 'Spanish'],
                'hourly_rate' => 150.00,
                'delivery_mode' => DeliveryMode::BOTH,
                'verification_status' => VerificationStatus::VERIFIED,
                'verified_at' => now(),
                'average_rating' => 4.8,
                'total_reviews' => 45,
            ],
            [
                'bio' => 'Passionate about helping couples and families build stronger relationships. Experienced in relationship counseling, conflict resolution, and communication skills training. Creating a safe space for healing and growth.',
                'modalities' => ['Couples Therapy', 'Family Systems Therapy', 'Emotionally Focused Therapy'],
                'years_experience' => 8,
                'languages' => ['English', 'Mandarin'],
                'hourly_rate' => 140.00,
                'delivery_mode' => DeliveryMode::ONLINE,
                'verification_status' => VerificationStatus::VERIFIED,
                'verified_at' => now(),
                'average_rating' => 4.9,
                'total_reviews' => 32,
            ],
            [
                'bio' => 'Dedicated to supporting individuals through life transitions, mental health challenges, and personal growth. Specializing in depression, anxiety, and stress management using holistic and culturally sensitive approaches.',
                'modalities' => ['Solution-Focused Therapy', 'Person-Centered Therapy', 'Strength-Based Therapy'],
                'years_experience' => 10,
                'languages' => ['English', 'French'],
                'hourly_rate' => 130.00,
                'delivery_mode' => DeliveryMode::BOTH,
                'verification_status' => VerificationStatus::VERIFIED,
                'verified_at' => now(),
                'average_rating' => 4.7,
                'total_reviews' => 28,
            ],
            [
                'bio' => 'Board-certified psychiatrist with expertise in medication management and psychotherapy. Treating a wide range of mental health conditions including mood disorders, ADHD, and anxiety disorders. Integrative approach combining medication and therapy.',
                'modalities' => ['Medication Management', 'Psychodynamic Therapy', 'Integrative Psychiatry'],
                'years_experience' => 15,
                'languages' => ['English'],
                'hourly_rate' => 200.00,
                'delivery_mode' => DeliveryMode::BOTH,
                'verification_status' => VerificationStatus::VERIFIED,
                'verified_at' => now(),
                'average_rating' => 4.9,
                'total_reviews' => 56,
            ],
            [
                'bio' => 'Experienced counselor specializing in young adults and career counseling. Helping clients navigate life transitions, build resilience, and achieve their personal and professional goals through empathetic and goal-oriented therapy.',
                'modalities' => ['Career Counseling', 'Life Coaching', 'Acceptance and Commitment Therapy'],
                'years_experience' => 6,
                'languages' => ['English', 'German'],
                'hourly_rate' => 120.00,
                'delivery_mode' => DeliveryMode::ONLINE,
                'verification_status' => VerificationStatus::VERIFIED,
                'verified_at' => now(),
                'average_rating' => 4.6,
                'total_reviews' => 18,
            ],
        ];

        foreach ($resourcePersons as $index => $user) {
            if (isset($profiles[$index])) {
                ResourcePersonProfile::create(array_merge(
                    ['user_id' => $user->id],
                    $profiles[$index]
                ));
            }
        }
    }
}
