<?php

namespace Database\Seeders;

use App\Models\ResourcePersonProfile;
use App\Models\Qualification;
use Illuminate\Database\Seeder;

class QualificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $profiles = ResourcePersonProfile::all();

        $qualifications = [
            // Dr. Sarah Johnson (Profile 1)
            [
                [
                    'title' => 'Ph.D. in Clinical Psychology',
                    'institution' => 'Stanford University',
                    'year_obtained' => 2011,
                ],
                [
                    'title' => 'Licensed Clinical Psychologist',
                    'institution' => 'California Board of Psychology',
                    'year_obtained' => 2012,
                ],
            ],
            // Dr. Michael Chen (Profile 2)
            [
                [
                    'title' => 'Master of Marriage and Family Therapy',
                    'institution' => 'University of Southern California',
                    'year_obtained' => 2015,
                ],
                [
                    'title' => 'Licensed Marriage and Family Therapist',
                    'institution' => 'California Board of Behavioral Sciences',
                    'year_obtained' => 2017,
                ],
            ],
            // Dr. Emily Rodriguez (Profile 3)
            [
                [
                    'title' => 'Master of Social Work (MSW)',
                    'institution' => 'Columbia University',
                    'year_obtained' => 2013,
                ],
                [
                    'title' => 'Licensed Clinical Social Worker',
                    'institution' => 'New York State Education Department',
                    'year_obtained' => 2015,
                ],
            ],
            // Dr. James Williams (Profile 4)
            [
                [
                    'title' => 'Doctor of Medicine (M.D.)',
                    'institution' => 'Harvard Medical School',
                    'year_obtained' => 2006,
                ],
                [
                    'title' => 'Board Certification in Psychiatry',
                    'institution' => 'American Board of Psychiatry and Neurology',
                    'year_obtained' => 2010,
                ],
            ],
            // Dr. Lisa Anderson (Profile 5)
            [
                [
                    'title' => 'Master of Arts in Counseling Psychology',
                    'institution' => 'University of Michigan',
                    'year_obtained' => 2017,
                ],
                [
                    'title' => 'Licensed Professional Counselor',
                    'institution' => 'Michigan Board of Counseling',
                    'year_obtained' => 2019,
                ],
            ],
        ];

        foreach ($profiles as $index => $profile) {
            if (isset($qualifications[$index])) {
                foreach ($qualifications[$index] as $qualification) {
                    Qualification::create(array_merge(
                        ['resource_person_profile_id' => $profile->id],
                        $qualification
                    ));
                }
            }
        }
    }
}
