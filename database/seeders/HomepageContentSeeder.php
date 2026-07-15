<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HomepageContentSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('landing_contents')->insert([
            'landing_headline'    => 'Welcome to GlobeHealthOrg',
            'landing_videotagline'=> 'Empowering Health Education Across India',
            'landing_videofile'   => null,
            'created_at'          => now(),
            'updated_at'          => now(),
        ]);

        DB::table('campus_contents')->insert([
            ['img_tag' => 'Main Campus', 'campus_img' => 'landingcampus/default.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['img_tag' => 'Library',     'campus_img' => 'landingcampus/default.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['img_tag' => 'Lab',         'campus_img' => 'landingcampus/default.jpg', 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('notice_contents')->insert([
            ['notice_content' => 'Admissions open for 2025-26 academic year', 'notice_file' => 'landingnotice/sample.pdf', 'created_at' => now(), 'updated_at' => now()],
            ['notice_content' => 'Examination schedule released for all courses', 'notice_file' => 'landingnotice/sample.pdf', 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_contents')->insert([
            ['about_course' => 'Bachelor of Computer Applications (BCA) is a 3-year undergraduate program focused on computer science and applications.', 'course_img_tags' => 'BCA', 'course_img' => 'landingcourse/default.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['about_course' => 'Bachelor of Science in Nursing (B.Sc Nursing) is a 4-year program preparing students for professional nursing careers.', 'course_img_tags' => 'B.Sc Nursing', 'course_img' => 'landingcourse/default.jpg', 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('youtube_contents')->insert([
            ['video_img_tag' => 'Campus Tour', 'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ', 'video_img' => 'landingyoutubevideos/default.jpg', 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('placementpartner_contents')->insert([
            ['partner_name' => 'Apollo Hospitals',   'partner_img' => 'landingpartner/default.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['partner_name' => 'Fortis Healthcare',  'partner_img' => 'landingpartner/default.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['partner_name' => 'Max Healthcare',     'partner_img' => 'landingpartner/default.jpg', 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('member_contents')->insert([
            ['member_name' => 'Dr. Rajesh Kumar',  'member_img' => 'landingmember/default.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['member_name' => 'Prof. Sunita Sharma','member_img' => 'landingmember/default.jpg', 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('blogs_contents')->insert([
            ['blog_title' => 'Top Health Careers in 2025', 'blog_content' => 'The healthcare industry is growing rapidly. Students pursuing health education today have access to a wide range of career opportunities in hospitals, clinics, research labs, and public health organizations across India and abroad.', 'blog_image' => 'landingblogs/default.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['blog_title' => 'Why Choose GlobeHealthOrg', 'blog_content' => 'GlobeHealthOrg is a premier institution offering quality health education with experienced faculty, modern infrastructure, and strong industry connections to help students build successful careers in healthcare.', 'blog_image' => 'landingblogs/default.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['blog_title' => 'Admission Process Explained', 'blog_content' => 'Applying to GlobeHealthOrg is simple. Fill out the online application form, upload your documents, and track your admission status in real time. Our team reviews every application carefully and responds promptly.', 'blog_image' => 'landingblogs/default.jpg', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
