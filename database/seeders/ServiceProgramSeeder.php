<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ServiceProgram;
use App\Enums\UserRole;
use App\Enums\DeliveryMode;
use Illuminate\Database\Seeder;

class ServiceProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $resourcePersons = User::where('role', UserRole::RESOURCE_PERSON)->get();

        $services = [
            // Dr. Sarah Johnson
            [
                [
                    'title' => 'Individual Therapy Session',
                    'description' => 'One-on-one cognitive behavioral therapy session focused on your specific mental health goals. Addressing anxiety, depression, and stress management.',
                    'price' => 150.00,
                    'duration_minutes' => 50,
                    'delivery_mode' => DeliveryMode::BOTH,
                    'is_active' => true,
                ],
                [
                    'title' => 'Mindfulness & Relaxation Session',
                    'description' => 'Learn mindfulness techniques and relaxation exercises to manage stress and improve emotional regulation.',
                    'price' => 120.00,
                    'duration_minutes' => 45,
                    'delivery_mode' => DeliveryMode::ONLINE,
                    'is_active' => true,
                ],
                [
                    'title' => 'Trauma Recovery Session',
                    'description' => 'Specialized trauma-informed therapy using evidence-based approaches to help you heal from past traumatic experiences.',
                    'price' => 175.00,
                    'duration_minutes' => 60,
                    'delivery_mode' => DeliveryMode::BOTH,
                    'is_active' => true,
                ],
            ],
            // Dr. Michael Chen
            [
                [
                    'title' => 'Couples Therapy',
                    'description' => 'Strengthen your relationship through evidence-based couples therapy. Work on communication, conflict resolution, and emotional connection.',
                    'price' => 180.00,
                    'duration_minutes' => 60,
                    'delivery_mode' => DeliveryMode::ONLINE,
                    'is_active' => true,
                ],
                [
                    'title' => 'Family Therapy Session',
                    'description' => 'Family systems therapy to improve family dynamics, communication, and resolve conflicts in a supportive environment.',
                    'price' => 200.00,
                    'duration_minutes' => 75,
                    'delivery_mode' => DeliveryMode::ONLINE,
                    'is_active' => true,
                ],
            ],
            // Dr. Emily Rodriguez
            [
                [
                    'title' => 'Life Transitions Counseling',
                    'description' => 'Navigate major life changes with support and guidance. Perfect for career changes, relocation, or relationship transitions.',
                    'price' => 130.00,
                    'duration_minutes' => 50,
                    'delivery_mode' => DeliveryMode::BOTH,
                    'is_active' => true,
                ],
                [
                    'title' => 'Stress & Anxiety Management',
                    'description' => 'Develop practical coping strategies for managing stress and anxiety in daily life using holistic approaches.',
                    'price' => 130.00,
                    'duration_minutes' => 45,
                    'delivery_mode' => DeliveryMode::ONLINE,
                    'is_active' => true,
                ],
            ],
            // Dr. James Williams
            [
                [
                    'title' => 'Psychiatric Evaluation',
                    'description' => 'Comprehensive psychiatric evaluation including diagnosis, medication review, and treatment planning.',
                    'price' => 250.00,
                    'duration_minutes' => 60,
                    'delivery_mode' => DeliveryMode::BOTH,
                    'is_active' => true,
                ],
                [
                    'title' => 'Medication Management',
                    'description' => 'Follow-up session for medication management and monitoring. Adjust medications as needed and address side effects.',
                    'price' => 180.00,
                    'duration_minutes' => 30,
                    'delivery_mode' => DeliveryMode::BOTH,
                    'is_active' => true,
                ],
                [
                    'title' => 'Psychotherapy with Medication',
                    'description' => 'Integrative approach combining medication management with psychodynamic therapy for comprehensive mental health care.',
                    'price' => 220.00,
                    'duration_minutes' => 50,
                    'delivery_mode' => DeliveryMode::BOTH,
                    'is_active' => true,
                ],
            ],
            // Dr. Lisa Anderson
            [
                [
                    'title' => 'Career Counseling Session',
                    'description' => 'Explore career options, overcome career challenges, and develop strategies to achieve your professional goals.',
                    'price' => 120.00,
                    'duration_minutes' => 50,
                    'delivery_mode' => DeliveryMode::ONLINE,
                    'is_active' => true,
                ],
                [
                    'title' => 'Young Adult Therapy',
                    'description' => 'Specialized therapy for young adults navigating identity, relationships, and life transitions.',
                    'price' => 110.00,
                    'duration_minutes' => 45,
                    'delivery_mode' => DeliveryMode::ONLINE,
                    'is_active' => true,
                ],
            ],
        ];

        foreach ($resourcePersons as $index => $user) {
            if (isset($services[$index])) {
                foreach ($services[$index] as $service) {
                    ServiceProgram::create(array_merge(
                        ['resource_person_id' => $user->id],
                        $service
                    ));
                }
            }
        }
    }
}
