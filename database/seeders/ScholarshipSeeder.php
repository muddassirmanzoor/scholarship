<?php

namespace Database\Seeders;

use App\Models\Scholarship;
use Illuminate\Database\Seeder;

class ScholarshipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Scholarship::create([
            'title' => 'Merit-Based Academic Excellence Scholarship',
            'description' => 'This scholarship is awarded to students who demonstrate exceptional academic performance and maintain a GPA of 3.8 or higher. Applicants must submit academic transcripts, letters of recommendation, and a personal statement.',
            'max_amount' => 5000.00,
            'deadline' => now()->addMonths(3),
            'status' => 'active',
        ]);

        Scholarship::create([
            'title' => 'Need-Based Financial Aid Scholarship',
            'description' => 'Designed to support students from low-income backgrounds who demonstrate financial need. Applicants must provide financial documentation and explain their financial circumstances.',
            'max_amount' => 3000.00,
            'deadline' => now()->addMonths(2),
            'status' => 'active',
        ]);

        Scholarship::create([
            'title' => 'STEM Research Scholarship',
            'description' => 'For students pursuing degrees in Science, Technology, Engineering, or Mathematics who are engaged in research projects. Requires research proposal and faculty endorsement.',
            'max_amount' => 7500.00,
            'deadline' => now()->addMonths(4),
            'status' => 'active',
        ]);

        Scholarship::create([
            'title' => 'Community Service Leadership Award',
            'description' => 'Recognizes students who have made significant contributions to their community through volunteer work and leadership activities. Requires documentation of service hours and impact.',
            'max_amount' => 2500.00,
            'deadline' => now()->addMonths(1),
            'status' => 'active',
        ]);

        Scholarship::create([
            'title' => 'International Student Scholarship',
            'description' => 'Specifically designed for international students studying abroad. Applicants must demonstrate cultural diversity contribution and academic merit.',
            'max_amount' => 4000.00,
            'deadline' => now()->addMonths(5),
            'status' => 'active',
        ]);

        Scholarship::create([
            'title' => 'Graduate Studies Fellowship',
            'description' => 'Advanced scholarship for graduate students pursuing master\'s or doctoral degrees. Requires research proposal, academic references, and statement of purpose.',
            'max_amount' => 10000.00,
            'deadline' => now()->addMonths(6),
            'status' => 'active',
        ]);
    }
} 