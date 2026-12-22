<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Notice;
use App\Models\RegionalCenter;
use App\Models\Setting;
use App\Models\StudentResult;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // -----------------------------------------------------------------
        // Admin user — CHANGE THE PASSWORD after first login!
        // -----------------------------------------------------------------
        User::updateOrCreate(
            ['email' => 'admin@sittechnology.org'],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin12345'),
            ]
        );

        // -----------------------------------------------------------------
        // Site settings (edit from Admin → Settings to rebrand the site)
        // -----------------------------------------------------------------
        Setting::setMany([
            'institute_name' => 'Sumaya Institute of Technology',
            'tagline' => 'Technology Training Center in Rajshahi',
            'logo' => '',
            'hero_bg_image' => '',
            'phone' => '01717135223',
            'phone2' => '01645713950',
            'email' => 'info@sittechnology.org',
            'address' => 'Katakhali, Rajshahi-6212',
            'facebook' => 'https://www.facebook.com/',
            'primary_color' => '#c8102e',
            'govt_reg_no' => '8373',
            'hero_title' => 'Build Your Career with Practical IT Training',
            'hero_subtitle' => 'Computer, freelancing and professional IT courses in Katakhali, Rajshahi — with hands-on lab practice and lifetime support.',
            'about_text' => "Sumaya Institute of Technology (SIT) is a computer and IT training institute in Katakhali, Rajshahi. We provide practical, job-focused training — from basic computer operation to web development, programming and freelancing — so students can build a real career with modern technology skills.\n\nOur classes combine theory with hands-on lab practice, review classes for every batch, recorded class videos and lifetime support for our students.",
            'director_name' => 'Md. Manirul Islam',
            'director_photo' => '',
            'director_message' => 'Our goal is to prepare skilled manpower for the nation. We start from the very beginning level and take every student step by step to an advanced, job-ready level — with practical knowledge they can use in the national and international market.',
            'admission_open' => '1',
            'popup_banner_image' => '',
            'popup_enabled' => '0',
            'footer_text' => 'Sumaya Institute of Technology — Katakhali, Rajshahi.',
            'developed_by_name' => 'Cyber Haven IT',
            'developed_by_url' => 'https://cyberhavenit.com',
        ]);

        // -----------------------------------------------------------------
        // Real SIT course list (from sittechnology.org/course-list).
        // Duration/fee are not in the source list — fill them in admin.
        // Course codes are not unique in the source (LS, DFC, DMS, DMA
        // repeat), so courses are keyed by slug, never by code.
        // [code, title, minimum qualification]
        // -----------------------------------------------------------------
        $courses = [
            ['DC', 'Diploma in Computer Science & ICT', 'S.S.C'],
            ['CA', 'Certificate in Computer Science Application/Certificate in Computer Office Application', 'S.S.C'],
            ['DCHE', 'Diploma in Computer Hardware & Science Engineering', 'S.S.C'],
            ['LS', 'Diploma in Library Science & Information Technology', 'B.A/B.S.S'],
            ['CAC', 'Certificate in Auto CAD', 'S.S.C'],
            ['DAC', 'Diploma in Auto CAD', 'S.S.C'],
            ['DWT', 'Diploma in Welding Technology', 'Class-V'],
            ['LS', 'Certificate in Land Surveyor (Amin ship Technology)', 'Class-VIII'],
            ['DM', 'Diploma in Dressmaking & Tailoring Technology', 'Class-V'],
            ['DA', 'Diploma in Automobile, Electronic & Electric', 'Class-V'],
            ['DF', 'Diploma in Food Preservation Technology', 'Class-V'],
            ['DEE', 'Diploma in Electric & Electronic Technology', 'S.S.C'],
            ['DE', 'Diploma in Electric Technology', 'Class-V'],
            ['DEH', 'Diploma in Electrical House Wiring', 'Class-V'],
            ['CH', 'Child Health Education Care Training for Housewives & K.G. Teachers', 'Class-V'],
            ['FAC', 'Certificate in Fine Arts And Culture (For Children & Mother)', 'Class-III'],
            ['DFC', 'Diploma in Fine Arts And Culture (Professional)', 'B.A/B.S.S'],
            ['DP', 'Diploma in Digital Photography Technology', 'Class-VIII'],
            ['DMS', 'Diploma in Multilingual Secretarial Science', 'S.S.C'],
            ['DLS', 'Diploma in Land Surveyor Technology (Amin ship)', 'Class-VIII'],
            ['CRAD', 'Certificate in Rural Agriculture Development', 'Class-V'],
            ['DRAD', 'Diploma in Rural Agriculture Development', 'Class-VIII'],
            ['DPRA', 'Diploma in Plumbing/Refrigeration & Air-condition', 'Class-V'],
            ['DMSCSP', 'Diploma in Mason, Steel Fixture, Carpenter, Sutiering & Painter', 'Class-V'],
            ['RDP', 'Diploma in Professional Course for Rural Doctors (Pathology-LMAF)', 'S.S.C'],
            ['RDAV', 'Diploma in Professional Course for Rural Doctors (Allopathic-LMAF)', 'S.S.C'],
            ['RDH', 'Diploma in Professional Course for Rural Doctors (Homeopathy-LMAF)', 'S.S.C'],
            ['RDDTL', 'Diploma in Professional Course for Rural Doctors (Dental-LMAF)', 'S.S.C'],
            ['DPMN', 'Diploma in Professional Course for Midwifery & Nursing Science', 'S.S.C'],
            ['DMA', 'Diploma in Mushroom & Api Culture', 'Class-V'],
            ['DMCS', 'Diploma in Mobile/Computer Servicing Technology', 'Class-V'],
            ['DFC', 'Diploma in Fine Arts & Craft', 'B.A/B.S.S'],
            ['DPED', 'Diploma in Physical Education', 'B.A/B.S.S'],
            ['DMS', 'Diploma in Medical Professional Course for Medicine & Surgery', 'H.S.C'],
            ['DSMT', 'Diploma in Sprayer Mechanic Technology', 'S.S.C'],
            ['DMPU', 'Diploma in Medical Professional Course for Paramedic in Unani/Dental', 'S.S.C'],
            ['DMPP', 'Diploma in Medical Professional Course on Pharmacist', 'S.S.C'],
            ['DLV', 'Diploma in Livestock, Veterinary & Poultry', 'S.S.C'],
            ['DMF', 'Diploma in Medical Faculty', 'H.S.C'],
            ['DMA', 'Diploma in Medical Assistant', 'S.S.C'],
            ['DRI', 'Diploma in Radiology & Imaging', 'S.S.C'],
            ['DAT', 'Diploma in Agriculture Technology', 'S.S.C'],
            ['DME', 'Diploma in Mechanical Engineering', 'H.S.C'],
            ['CD', 'Certificate in Computer Database Programming', 'S.S.C'],
            ['DEM', 'Diploma in Electric Machine Technology', 'Class-VIII'],
            ['DGM', 'Diploma in Graphics Design & Multimedia', 'S.S.C'],
            ['CE', 'Diploma in Civil Engineering', 'S.S.C'],
            ['DMT', 'Diploma in Mechanical Technology', 'S.S.C'],
            ['CMT', 'Certificate in Mason Technology', 'Class-V'],
            ['CPP', 'Certificate in Plumbing & Pipe Fitting Technology', 'Class-V'],
            ['DEEE', 'Diploma in Electrical & Electronics Engineering', 'S.S.C'],
            ['CVD', 'Certificate in Vehicles Driving Technology', 'Class-VIII'],
            ['DDF', 'Diploma in Draftsmanship Technology', 'S.S.C'],
            ['CDMT', 'Certificate in Vehicles Mechanics Technology', 'Class-VIII'],
            ['DEMRT', 'Diploma in Electrical and Mobile Repairing Technology', 'S.S.C'],
            ['DRTMRT', 'Diploma in Radio, TV and Mobile Repairing Technology', 'S.S.C'],
        ];

        $usedSlugs = [];
        foreach ($courses as $i => [$code, $title, $qualification]) {
            $slug = \Illuminate\Support\Str::slug($title);
            $base = $slug;
            $n = 2;
            while (isset($usedSlugs[$slug])) {
                $slug = $base . '-' . $n++;
            }
            $usedSlugs[$slug] = true;

            Course::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $title,
                    'course_code' => $code,
                    'minimum_qualification' => $qualification,
                    'status' => true,
                    'sort_order' => $i + 1,
                ]
            );
        }

        // -----------------------------------------------------------------
        // Regional center (from sittechnology.org/regional-center — the old
        // page listed this same center 7 times as placeholder duplicates,
        // so only one is seeded; add real centers from Admin)
        // -----------------------------------------------------------------
        RegionalCenter::updateOrCreate(
            ['rc_no' => 'SIT-01'],
            [
                'director_name' => 'Maniruzzaman Mani',
                'name' => 'Sumaya Institute of Technology',
                'address' => 'Katakhali, Rajshahi',
                'sort_order' => 1,
                'status' => true,
            ]
        );

        // -----------------------------------------------------------------
        // Sample notices
        // -----------------------------------------------------------------
        $notices = [
            ['Admission Open for New Batches', 'Admission is now open for Office Application, Web Design & Development and Freelancing batches. Visit the office or apply online from the Admission page.'],
            ['Student Result Published', 'Results of the last completed batches have been published. Students can check their result from the Student Result page using their registration number.'],
            ['New Computer Lab Practice Schedule', 'Practice lab support is available for weak students every working day. Please contact your course teacher for your practice time.'],
        ];

        foreach ($notices as $i => [$title, $body]) {
            Notice::updateOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($title)],
                [
                    'title' => $title,
                    'body' => $body,
                    'notice_date' => now()->subDays($i * 3)->toDateString(),
                    'status' => true,
                ]
            );
        }

        // -----------------------------------------------------------------
        // Sample student results (for testing search — delete in admin
        // after importing the real WordPress data)
        // -----------------------------------------------------------------
        $results = [
            [
                'registration_number' => 'SIT-2026-0001',
                'roll_no' => '101',
                'student_name' => 'Sample Student One',
                'father_name' => 'Sample Father',
                'mother_name' => 'Sample Mother',
                'cgpa' => '3.85',
                'subject' => 'Office Application',
                'course_duration' => '3 Months',
                'passing_year' => '2026',
                'date_of_birth' => '2005-01-15',
                'address' => 'Katakhali, Rajshahi',
            ],
            [
                'registration_number' => 'SIT-2026-0002',
                'roll_no' => '102',
                'student_name' => 'Sample Student Two',
                'father_name' => 'Sample Father',
                'mother_name' => 'Sample Mother',
                'cgpa' => '3.92',
                'subject' => 'Web Design & Development',
                'course_duration' => '6 Months',
                'passing_year' => '2026',
                'date_of_birth' => '2004-06-20',
                'address' => 'Rajshahi Sadar, Rajshahi',
            ],
            [
                'registration_number' => 'SIT-2025-0107',
                'roll_no' => '107',
                'student_name' => 'Sample Student Three',
                'father_name' => 'Sample Father',
                'mother_name' => 'Sample Mother',
                'cgpa' => '3.67',
                'subject' => 'Graphics Design',
                'course_duration' => '4 Months',
                'passing_year' => '2025',
                'date_of_birth' => '2006-03-10',
                'address' => 'Paba, Rajshahi',
            ],
        ];

        foreach ($results as $result) {
            StudentResult::updateOrCreate(
                ['registration_number' => $result['registration_number']],
                $result
            );
        }
    }
}
