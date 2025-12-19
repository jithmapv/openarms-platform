<?php

namespace Database\Seeders;

use App\Models\Specialization;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SpecializationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $specializations = [
            ['name' => 'Anxiety & Stress Management', 'description' => 'Treatment for anxiety disorders, panic attacks, and stress-related issues'],
            ['name' => 'Depression & Mood Disorders', 'description' => 'Treatment for depression, bipolar disorder, and other mood disorders'],
            ['name' => 'Cognitive Behavioral Therapy (CBT)', 'description' => 'Evidence-based therapy focusing on thoughts, feelings, and behaviors'],
            ['name' => 'Couples Therapy', 'description' => 'Relationship counseling and marital therapy'],
            ['name' => 'Family Therapy', 'description' => 'Therapy involving family members to improve communication and resolve conflicts'],
            ['name' => 'Child & Adolescent Psychology', 'description' => 'Mental health services for children and teenagers'],
            ['name' => 'Trauma & PTSD', 'description' => 'Treatment for trauma-related disorders and post-traumatic stress'],
            ['name' => 'Addiction & Substance Abuse', 'description' => 'Treatment for addiction and substance use disorders'],
            ['name' => 'Eating Disorders', 'description' => 'Treatment for anorexia, bulimia, and other eating disorders'],
            ['name' => 'OCD & Related Disorders', 'description' => 'Treatment for obsessive-compulsive disorder and related conditions'],
            ['name' => 'Sleep Disorders', 'description' => 'Treatment for insomnia and other sleep-related issues'],
            ['name' => 'Career Counseling', 'description' => 'Guidance on career choices and professional development'],
            ['name' => 'Grief & Loss', 'description' => 'Support for coping with loss and bereavement'],
            ['name' => 'ADHD & Learning Disabilities', 'description' => 'Assessment and treatment for ADHD and learning disorders'],
            ['name' => 'Mindfulness & Meditation', 'description' => 'Mindfulness-based stress reduction and meditation techniques'],
        ];

        foreach ($specializations as $spec) {
            Specialization::firstOrCreate(
                ['slug' => Str::slug($spec['name'])],
                [
                    'name' => $spec['name'],
                    'description' => $spec['description']
                ]
            );
        }

        $this->command->info('Specializations seeded successfully.');
    }
}
