<?php

namespace Database\Seeders;

use App\Models\AiBuilder;
use App\Models\AiEvaluation;
use App\Models\Blog;
use App\Models\CareerApplication;
use App\Models\Inquiry;
use App\Models\NewsletterSubscriber;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@daxtonitss.com'],
            [
                'name' => 'Daxton Admin',
                'password' => Hash::make('Daxton@2026'),
                'email_verified_at' => now(),
            ]
        );

        if (Inquiry::count() === 0) {
            Inquiry::insert([
                [
                    'name' => 'Rohan Deshmukh',
                    'email' => 'rohan.d@vertexbpo.in',
                    'phone' => '+91 98230 11223',
                    'company' => 'Vertex Global BPO',
                    'service_interest' => 'ManPlanDx (SaaS)',
                    'source_page' => 'contact',
                    'message' => 'Evaluating 52-week LTCP and multi-site seat planning across Pune and Hyderabad ODC floors (1,400 seats).',
                    'status' => 'new',
                    'created_at' => now()->subHours(3),
                    'updated_at' => now()->subHours(3),
                ],
                [
                    'name' => 'Ananya Kulkarni',
                    'email' => 'ananya@fincorecloud.com',
                    'phone' => '+91 97650 88991',
                    'company' => 'FinCore Cloud Systems',
                    'service_interest' => 'Enterprise AI',
                    'source_page' => 'home-roi',
                    'message' => 'Looking for tenant-isolated Appi AI copilots connected to Salesforce and internal compliance SOPs.',
                    'status' => 'contacted',
                    'created_at' => now()->subDays(1),
                    'updated_at' => now()->subHours(12),
                ],
                [
                    'name' => 'Vikram Joshi',
                    'email' => 'v.joshi@meridianhealth.org',
                    'phone' => '+91 90112 44556',
                    'company' => 'Meridian Care Desk',
                    'service_interest' => 'QualDX (SaaS)',
                    'source_page' => 'products',
                    'message' => 'Need automated transaction quality audits across 650 voice & email agents with defect loss tracking.',
                    'status' => 'qualified',
                    'created_at' => now()->subDays(3),
                    'updated_at' => now()->subDays(1),
                ],
                [
                    'name' => 'Sneha Patil',
                    'email' => 'sneha@sahaydrimart.in',
                    'phone' => '+91 98901 33445',
                    'company' => 'Sahyadri Retail Group',
                    'service_interest' => 'Website Development & Design',
                    'source_page' => 'smb',
                    'message' => 'Rebuilding corporate site and B2B dealer portal in Laravel with SEO and Instagram funnel.',
                    'status' => 'won',
                    'created_at' => now()->subDays(5),
                    'updated_at' => now()->subDays(2),
                ],
            ]);
        }

        if (CareerApplication::count() === 0) {
            CareerApplication::insert([
                [
                    'role' => 'Senior Laravel & Full-Stack Engineer',
                    'training_course' => null,
                    'name' => 'Aditya Pawar',
                    'email' => 'aditya.pawar@devmail.in',
                    'phone' => '+91 95450 22110',
                    'city' => 'Pune',
                    'experience' => '4.5 yrs',
                    'graduation_degree' => 'B.E. Computer Engineering',
                    'training_mode' => 'Hybrid',
                    'interested_in_ppo' => false,
                    'portfolio_url' => 'https://github.com/adityapawar-dev',
                    'resume_original_name' => 'Aditya_Pawar_Laravel_CV.pdf',
                    'note' => 'Built multi-tenant SaaS billing and queue systems in Laravel 11 + MySQL.',
                    'status' => 'shortlisted',
                    'created_at' => now()->subDays(1),
                    'updated_at' => now()->subHours(6),
                ],
                [
                    'role' => 'Software Development & AI Intern',
                    'training_course' => 'Full-Stack + Appi AI Track',
                    'name' => 'Prachi Shinde',
                    'email' => 'prachi.shinde@outlook.com',
                    'phone' => '+91 88061 77442',
                    'city' => 'Satara',
                    'experience' => 'Fresher',
                    'graduation_degree' => 'B.Tech AI & Data Science',
                    'training_mode' => 'On-Site',
                    'interested_in_ppo' => true,
                    'portfolio_url' => 'https://linkedin.com/in/prachi-shinde',
                    'resume_original_name' => 'Prachi_Shinde_Resume.pdf',
                    'note' => 'Interested in Daxton Academy internship leading to PPO.',
                    'status' => 'received',
                    'created_at' => now()->subHours(8),
                    'updated_at' => now()->subHours(8),
                ],
                [
                    'role' => 'Cloud & Cybersecurity Analyst (SOC / VAPT)',
                    'training_course' => null,
                    'name' => 'Siddharth Kale',
                    'email' => 'skale.sec@proton.me',
                    'phone' => '+91 99220 55678',
                    'city' => 'Pune',
                    'experience' => '3 yrs',
                    'graduation_degree' => 'MCA Cybersecurity',
                    'training_mode' => 'On-Site',
                    'interested_in_ppo' => false,
                    'portfolio_url' => 'https://linkedin.com/in/siddharthkale-sec',
                    'resume_original_name' => 'Siddharth_Kale_VAPT.pdf',
                    'note' => 'CEH certified with hands-on OWASP API pentesting & Sentinel SIEM experience.',
                    'status' => 'interviewed',
                    'created_at' => now()->subDays(4),
                    'updated_at' => now()->subDays(1),
                ],
            ]);
        }

        if (AiEvaluation::count() === 0) {
            AiEvaluation::insert([
                [
                    'name' => 'Tanvi Gokhale',
                    'email' => 'tanvi.g@mail.com',
                    'phone' => '+91 98225 44109',
                    'designation' => 'Operations Team Lead',
                    'experience_years' => '6 yrs',
                    'ai_score' => 84,
                    'ip_location' => 'Pune, MH, IN',
                    'utr_number' => 'UTR435912880142',
                    'payment_status' => 'pending',
                    'suitability_summary' => 'Strong WFM & SLA governance background; recommended to highlight Erlang-C forecasting metrics.',
                    'created_at' => now()->subHours(5),
                    'updated_at' => now()->subHours(5),
                ],
                [
                    'name' => 'Karan Mehta',
                    'email' => 'karan.mehta@gmail.com',
                    'phone' => '+91 99700 66231',
                    'designation' => 'Full-Stack Developer',
                    'experience_years' => '2.5 yrs',
                    'ai_score' => 78,
                    'ip_location' => 'Mumbai, MH, IN',
                    'utr_number' => 'UTR435899114023',
                    'payment_status' => 'verified',
                    'suitability_summary' => 'Solid Laravel + React portfolio; add automated testing & CI/CD outcomes for higher ATS score.',
                    'created_at' => now()->subDays(2),
                    'updated_at' => now()->subDays(1),
                ],
            ]);
        }

        if (AiBuilder::count() === 0) {
            AiBuilder::insert([
                [
                    'name' => 'Neha Chavan',
                    'email' => 'neha.chavan@yahoo.com',
                    'phone' => '+91 91452 33098',
                    'target_role' => 'QA Analyst — Voice & Email',
                    'utr_number' => 'UTR435920045118',
                    'payment_status' => 'pending',
                    'status' => 'generated',
                    'notes' => 'Generated ATS-friendly resume emphasizing QualDX-style rubric auditing.',
                    'created_at' => now()->subHours(9),
                    'updated_at' => now()->subHours(9),
                ],
                [
                    'name' => 'Omkar Salunkhe',
                    'email' => 'omkar.s@gmail.com',
                    'phone' => '+91 97640 12098',
                    'target_role' => 'Data Engineer (ETL)',
                    'utr_number' => 'UTR435812398445',
                    'payment_status' => 'verified',
                    'status' => 'verified',
                    'notes' => 'Finalized resume exported for BigQuery / Snowflake roles.',
                    'created_at' => now()->subDays(3),
                    'updated_at' => now()->subDays(2),
                ],
            ]);
        }

        if (Blog::count() === 0) {
            Blog::insert([
                [
                    'title' => 'Replacing Fragile Spreadsheets with Governed 52-Week Capacity Planning',
                    'slug' => 'governed-52-week-capacity-planning',
                    'category' => 'Workforce Intelligence',
                    'cover_image' => '/images/editorial-workstation.jpg',
                    'excerpt' => 'How multi-site BPOs eliminate ODC seat shortages and spreadsheet formula drift using locked Erlang-C forecasting in ManPlanDx.',
                    'content' => 'Enterprise contact centers operate across volatile volumes, attrition curves, and dedicated client ODCs. By migrating from ad-hoc Excel trackers to a governed WFM platform like ManPlanDx, operations leaders align headcount, classroom capacity, and physical desk supply 52 weeks out with complete auditability.',
                    'status' => 'published',
                    'published_at' => now()->subDays(4),
                    'created_at' => now()->subDays(4),
                    'updated_at' => now()->subDays(4),
                ],
                [
                    'title' => 'Deploying Tenant-Isolated Appi AI Copilots Without Exposing Enterprise Data',
                    'slug' => 'tenant-isolated-appi-ai-copilots',
                    'category' => 'Enterprise AI',
                    'cover_image' => '/images/ai-hardware-macro.jpg',
                    'excerpt' => 'A Zero-Trust blueprint for running retrieval-augmented copilots inside AWS Bedrock, Azure OpenAI, and Google Vertex AI VPCs.',
                    'content' => 'Security leaders rightly hesitate to connect proprietary SOPs and customer records to public models. Daxton ITSS architects tenant-isolated RAG pipelines with role-based access control, full prompt audit trails, and zero external model training.',
                    'status' => 'published',
                    'published_at' => now()->subDays(10),
                    'created_at' => now()->subDays(10),
                    'updated_at' => now()->subDays(10),
                ],
            ]);
        }

        NewsletterSubscriber::firstOrCreate(['email' => 'ops-lead@enterprise-demo.in'], ['source' => 'footer']);
    }
}
