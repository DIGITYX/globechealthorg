<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Careers are now admin-managed:
     *
     *  - career_jobs         : the openings shown on the public Careers page
     *  - career_applications : applications submitted from that page (resume
     *                          stored under storage/app/public/career-resumes)
     *
     * The table is seeded with the openings the design shipped with so the
     * page looks unchanged until an admin edits them.
     */
    public function up(): void
    {
        if (!Schema::hasTable('career_jobs')) {
            Schema::create('career_jobs', function (Blueprint $table) {
                $table->id();
                $table->string('title', 150);
                $table->string('organization', 150);
                $table->boolean('is_own')->default(false);
                $table->string('location', 100)->nullable();
                $table->string('job_type', 50)->nullable();
                $table->string('experience', 100)->nullable();
                $table->string('salary', 100)->nullable();
                $table->text('description')->nullable();
                $table->json('requirements')->nullable();
                $table->json('responsibilities')->nullable();
                $table->timestamp('posted_at')->nullable();
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('career_applications')) {
            Schema::create('career_applications', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('career_job_id')->nullable()->index();
                $table->string('job_title', 150);
                $table->string('organization', 150)->nullable();
                $table->string('name', 100);
                $table->string('email', 150);
                $table->string('phone', 30);
                $table->string('experience', 100)->nullable();
                $table->text('note')->nullable();
                $table->string('resume_path', 255);
                $table->string('resume_name', 255);
                $table->boolean('is_read')->default(false)->index();
                $table->timestamps();
            });
        }

        if (DB::table('career_jobs')->count() === 0) {
            $now = now();
            $jobs = [
                ['Academic Coordinator', 'Globe Allied Healthcare Skill Council', true, 'Kolkata', 'Full-time', '2–4 years', 'As per norms', 2, 'Coordinate course delivery, timetables and examinations across study centres.', ['Graduate in any discipline; healthcare education background preferred', 'Good communication and MS Office skills', 'Experience in academic administration'], ['Plan and monitor class schedules', 'Coordinate with study centres', 'Support examination activities']],
                ['Admission Counsellor', 'Globe Allied Healthcare Skill Council', true, 'Kolkata', 'Full-time', '1–3 years', 'Fixed + incentive', 4, 'Guide prospective students on courses, eligibility and the online admission process.', ['Excellent communication in Bengali, English and Hindi', 'Counselling or sales experience is an advantage'], ['Handle student enquiries', 'Assist with admission formalities', 'Maintain enquiry records']],
                ['Clinical Trainer – Medical Lab Technology', 'Globe Allied Healthcare Skill Council', true, 'Kolkata', 'Part-time', '3+ years', 'Per session', 6, 'Deliver practical training for allied health students in lab techniques.', ['DMLT / BMLT / MLT degree', 'Minimum 3 years of lab experience'], ['Conduct practical sessions', 'Evaluate student performance']],
                ['Study Centre Relationship Executive', 'Globe Allied Healthcare Skill Council', true, 'West Bengal', 'Full-time', '1–2 years', 'As per norms', 9, 'Support affiliated study centres and ensure smooth communication with the head office.', ['Graduate', 'Willingness to travel within the state'], ['Visit and support study centres', 'Share compliance updates']],
                ['Staff Nurse', 'Sample Partner Hospital A', false, 'Kolkata', 'Full-time', '1–3 years', '₹ 18,000 – 28,000', 1, 'Provide patient care in general wards under physician supervision.', ['GNM / B.Sc Nursing with registration', 'Experience in a hospital setting preferred'], ['Administer medication', 'Monitor patient vitals', 'Maintain case records']],
                ['Medical Laboratory Technician', 'Sample Partner Diagnostics B', false, 'Howrah', 'Full-time', '0–2 years', '₹ 15,000 – 24,000', 3, 'Perform routine pathology tests and ensure sample quality.', ['DMLT / BMLT', 'Knowledge of hematology and biochemistry'], ['Process samples', 'Operate lab equipment', 'Report results']],
                ['Phlebotomist / Sample Collector', 'Sample Partner Diagnostics B', false, 'Kolkata', 'Full-time', 'Fresher welcome', '₹ 12,000 – 18,000', 5, 'Collect blood samples at the centre and through home visits.', ['Phlebotomy certificate preferred', 'Own two-wheeler is an advantage'], ['Collect and label samples', 'Follow safety protocols']],
                ['Cardiac Care Technician', 'Sample Partner Nursing Home C', false, 'Siliguri', 'Full-time', '1–2 years', '₹ 20,000 – 30,000', 7, 'Assist cardiologists with ECG, TMT and echo procedures.', ['Diploma in Cardiac Care Technology', 'Experience with ECG / TMT'], ['Perform ECG and TMT', 'Assist during procedures']],
                ['Patient Care Assistant', 'Sample Partner Nursing Home C', false, 'Kolkata', 'Contract', 'Fresher welcome', '₹ 10,000 – 15,000', 8, 'Support patients with daily care and mobility under nursing supervision.', ['Patient care / GDA certificate', 'Compassionate and punctual'], ['Assist with daily activities', 'Support nursing staff']],
                ['Radiology Technician (X-Ray / CT)', 'Sample Partner Hospital A', false, 'Durgapur', 'Full-time', '2+ years', '₹ 22,000 – 32,000', 10, 'Operate imaging equipment and ensure radiation safety.', ['Diploma / degree in Radiology', 'AERB registration preferred'], ['Perform imaging procedures', 'Maintain equipment logs']],
                ['Healthcare Trainer (Internship)', 'Sample Partner Institute D', false, 'Remote', 'Internship', 'Fresher welcome', 'Stipend', 12, 'Assist senior trainers in preparing material and conducting workshops.', ['Pursuing / completed a healthcare diploma or degree'], ['Prepare training content', 'Assist in sessions']],
                ['Front Office Executive', 'Sample Partner Hospital A', false, 'Kolkata', 'Full-time', '1+ year', '₹ 14,000 – 20,000', 14, 'Manage reception, appointments and patient registration.', ['Graduate', 'Good communication', 'Basic computer skills'], ['Register patients', 'Handle calls and appointments']],
            ];

            foreach ($jobs as [$title, $org, $own, $loc, $type, $exp, $sal, $days, $desc, $req, $res]) {
                DB::table('career_jobs')->insert([
                    'title' => $title,
                    'organization' => $org,
                    'is_own' => $own,
                    'location' => $loc,
                    'job_type' => $type,
                    'experience' => $exp,
                    'salary' => $sal,
                    'description' => $desc,
                    'requirements' => json_encode($req),
                    'responsibilities' => json_encode($res),
                    'posted_at' => $now->copy()->subDays($days),
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('career_applications');
        Schema::dropIfExists('career_jobs');
    }
};
