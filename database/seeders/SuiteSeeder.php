<?php

namespace Database\Seeders;

use App\Data\DaxtonCatalog;
use App\Models\AgencyCampaign;
use App\Models\AgencyClient;
use App\Models\AppiChatLog;
use App\Models\AuditLog;
use App\Models\ContentCalendarItem;
use App\Models\Expense;
use App\Models\Inquiry;
use App\Models\InstagramPost;
use App\Models\JobOpening;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuiteSeeder extends Seeder
{
    public function run(): void
    {
        // Team accounts for RBAC showcase
        User::updateOrCreate(['email' => 'sales@daxtonitss.com'], [
            'name' => 'Riya Kulkarni (Sales)',
            'password' => Hash::make('Sales@2026'),
            'role' => 'sales',
            'is_active' => true,
        ]);
        User::updateOrCreate(['email' => 'hr@daxtonitss.com'], [
            'name' => 'Meera Deshpande (HR)',
            'password' => Hash::make('Hr@2026'),
            'role' => 'hr',
            'is_active' => true,
        ]);
        User::updateOrCreate(['email' => 'agency@daxtonitss.com'], [
            'name' => 'Aarav Joshi (Marketing)',
            'password' => Hash::make('Agency@2026'),
            'role' => 'marketing',
            'is_active' => true,
        ]);

        // Upgrade existing inquiries with realistic follow-ups & estimated values
        Inquiry::where('company', 'Vertex Global BPO')->update([
            'assigned_to' => 'Riya Kulkarni (Sales)',
            'follow_up_date' => now()->addDays(2)->toDateString(),
            'estimated_value' => 450000,
            'utm_source' => 'linkedin-campaign',
        ]);
        Inquiry::where('company', 'FinCore Cloud Systems')->update([
            'assigned_to' => 'Riya Kulkarni (Sales)',
            'follow_up_date' => now()->addDays(1)->toDateString(),
            'estimated_value' => 680000,
            'utm_source' => 'roi-studio',
        ]);
        Inquiry::where('company', 'Meridian Care Desk')->update([
            'assigned_to' => 'Daxton Admin',
            'estimated_value' => 920000,
            'utm_source' => 'sumwave-referral',
        ]);
        Inquiry::where('company', 'Sahyadri Retail Group')->update([
            'assigned_to' => 'Aarav Joshi (Marketing)',
            'estimated_value' => 185000,
            'utm_source' => 'instagram-bio',
        ]);

        // Dynamic Job Openings (synced from catalog)
        if (JobOpening::count() === 0) {
            foreach (DaxtonCatalog::careers() as $job) {
                JobOpening::create([
                    'title' => $job['role'],
                    'team' => $job['team'],
                    'location' => $job['location'],
                    'type' => $job['type'],
                    'experience' => $job['type'] === 'Internship' ? '0–1 yr' : '2–5 yrs',
                    'summary' => $job['summary'],
                    'is_active' => true,
                ]);
            }
        }

        // Dynamic Instagram Gallery Posts
        if (InstagramPost::count() === 0) {
            foreach (DaxtonCatalog::instagramGallery() as $idx => $post) {
                InstagramPost::create([
                    'image_path' => $post['image'],
                    'category' => $post['category'],
                    'tag' => $post['tag'],
                    'caption' => $post['caption'],
                    'likes_label' => $post['likes'],
                    'posted_label' => $post['date'],
                    'permalink' => 'https://www.instagram.com/daxtonitss',
                    'sort_order' => $idx + 1,
                    'is_visible' => true,
                ]);
            }
        }

        // Site Settings defaults
        $defaults = [
            ['phone', '+91 92092 77079', 'contact'],
            ['email', 'contact@daxtonitss.com', 'contact'],
            ['instagram_url', 'https://www.instagram.com/daxtonitss', 'social'],
            ['linkedin_url', 'https://www.linkedin.com/company/daxton-it-services-solutions-pvt-ltd-2021', 'social'],
            ['x_url', 'https://x.com/DaxtonItssPvt', 'social'],
            ['facebook_url', 'https://www.facebook.com/daxtonitss', 'social'],
            ['announcement_banner', '', 'general'],
            ['monthly_expense_budget', '350000', 'finance'],
            ['pune_hours', 'Mon – Sat · 09:30 – 19:00 IST', 'contact'],
            ['satara_hours', 'Mon – Sat · 09:30 – 19:00 IST', 'contact'],
        ];
        foreach ($defaults as [$k, $v, $g]) {
            SiteSetting::firstOrCreate(['key' => $k], ['value' => $v, 'group' => $g]);
        }

        // Daxfyn-style Expense & Income Ledger
        if (Expense::count() === 0) {
            Expense::insert([
                ['type' => 'income', 'title' => 'ManPlanDx Annual Retainer — Vertex BPO', 'category' => 'SaaS Subscription', 'amount' => 240000, 'payment_method' => 'Bank', 'office' => 'Pune', 'vendor' => 'Vertex Global BPO', 'reference_no' => 'INV-2026-104', 'txn_date' => now()->subDays(2)->toDateString(), 'notes' => 'Q4 license tranche', 'recorded_by' => 'Daxton Admin', 'created_at' => now(), 'updated_at' => now()],
                ['type' => 'income', 'title' => 'Digital Marketing Retainer — Sahyadri Retail', 'category' => 'Agency Retainer', 'amount' => 65000, 'payment_method' => 'UPI', 'office' => 'Satara', 'vendor' => 'Sahyadri Retail Group', 'reference_no' => 'INV-2026-109', 'txn_date' => now()->subDays(4)->toDateString(), 'notes' => 'SEO + Instagram Reels package', 'recorded_by' => 'Aarav Joshi (Marketing)', 'created_at' => now(), 'updated_at' => now()],
                ['type' => 'income', 'title' => 'Custom Portal Milestone — Kaveri Agro', 'category' => 'Project Billing', 'amount' => 115000, 'payment_method' => 'Bank', 'office' => 'Satara', 'vendor' => 'Kaveri Agro Tech', 'reference_no' => 'INV-2026-112', 'txn_date' => now()->subDays(9)->toDateString(), 'notes' => 'Phase 2 sign-off', 'recorded_by' => 'Daxton Admin', 'created_at' => now(), 'updated_at' => now()],
                ['type' => 'expense', 'title' => 'Pune HQ Office Rent — Bramha Skyone', 'category' => 'Office Rent', 'amount' => 68000, 'payment_method' => 'Bank', 'office' => 'Pune', 'vendor' => 'Bramha Realty', 'reference_no' => 'EXP-882', 'txn_date' => now()->subDays(1)->toDateString(), 'notes' => 'Monthly lease', 'recorded_by' => 'Daxton Admin', 'created_at' => now(), 'updated_at' => now()],
                ['type' => 'expense', 'title' => 'Satara Ops Hub Rent & Electricity', 'category' => 'Office Rent', 'amount' => 24500, 'payment_method' => 'UPI', 'office' => 'Satara', 'vendor' => 'Generation Building Trust', 'reference_no' => 'EXP-885', 'txn_date' => now()->subDays(3)->toDateString(), 'notes' => 'Powai Naka office', 'recorded_by' => 'Daxton Admin', 'created_at' => now(), 'updated_at' => now()],
                ['type' => 'expense', 'title' => 'AWS / Azure OpenAI Cloud Infrastructure', 'category' => 'Cloud & Infra', 'amount' => 42800, 'payment_method' => 'Card', 'office' => 'Shared', 'vendor' => 'Amazon Web Services', 'reference_no' => 'AWS-DEC-26', 'txn_date' => now()->subDays(5)->toDateString(), 'notes' => 'Production SaaS & Appi AI inference', 'recorded_by' => 'Daxton Admin', 'created_at' => now(), 'updated_at' => now()],
                ['type' => 'expense', 'title' => 'Meta & Google Ads Spend — Agency Pool', 'category' => 'Marketing Ads', 'amount' => 38500, 'payment_method' => 'Card', 'office' => 'Shared', 'vendor' => 'Meta Platforms / Google', 'reference_no' => 'ADS-901', 'txn_date' => now()->subDays(6)->toDateString(), 'notes' => 'Daxton brand + client test creatives', 'recorded_by' => 'Aarav Joshi (Marketing)', 'created_at' => now(), 'updated_at' => now()],
                ['type' => 'expense', 'title' => 'Team Offsite Travel & Studio Coffee', 'category' => 'Operations', 'amount' => 9200, 'payment_method' => 'UPI', 'office' => 'Satara', 'vendor' => 'Local Vendors', 'reference_no' => 'EXP-891', 'txn_date' => now()->subDays(7)->toDateString(), 'notes' => 'Pune-Satara sprint sync', 'recorded_by' => 'Meera Deshpande (HR)', 'created_at' => now(), 'updated_at' => now()],
                ['type' => 'expense', 'title' => 'Figma, Workspace & GitHub Seats', 'category' => 'Software Tools', 'amount' => 14900, 'payment_method' => 'Card', 'office' => 'Shared', 'vendor' => 'Google / GitHub / Figma', 'reference_no' => 'SaaS-412', 'txn_date' => now()->subDays(11)->toDateString(), 'notes' => 'Monthly team tools', 'recorded_by' => 'Daxton Admin', 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        // Digital Marketing Agency Clients, Campaigns & Content Calendar
        if (AgencyClient::count() === 0) {
            $c1 = AgencyClient::create([
                'name' => 'Sahyadri Retail Group',
                'industry' => 'Retail & FMCG',
                'contact_name' => 'Sneha Patil',
                'contact_phone' => '+91 98901 33445',
                'instagram_handle' => '@sahyadriretail',
                'website_url' => 'https://daxtonitss.com',
                'monthly_retainer' => 65000,
                'services_scope' => 'Instagram Reels, Meta Ads, Local SEO',
                'account_manager' => 'Aarav Joshi (Marketing)',
                'status' => 'active',
                'renewal_date' => now()->addDays(24)->toDateString(),
                'notes' => 'Scaling festive offers across Pune & Satara stores.',
            ]);
            $c2 = AgencyClient::create([
                'name' => 'Kaveri Agro Tech',
                'industry' => 'AgriTech B2B',
                'contact_name' => 'Prasad Mane',
                'contact_phone' => '+91 97654 22109',
                'instagram_handle' => '@kaveriagrotech',
                'monthly_retainer' => 45000,
                'services_scope' => 'Google Ads, Lead Gen Landing Page, YouTube',
                'account_manager' => 'Aarav Joshi (Marketing)',
                'status' => 'active',
                'renewal_date' => now()->addDays(15)->toDateString(),
            ]);
            $c3 = AgencyClient::create([
                'name' => 'Indraneel Pets / Daxton Store',
                'industry' => 'E-Commerce',
                'contact_name' => 'Rohan More',
                'contact_phone' => '+91 92092 77079',
                'instagram_handle' => '@daxtonitss',
                'monthly_retainer' => 35000,
                'services_scope' => 'Instagram Shop, Performance Ads, Influencer Collabs',
                'account_manager' => 'Daxton Admin',
                'status' => 'onboarding',
                'renewal_date' => now()->addMonth()->toDateString(),
            ]);

            AgencyCampaign::insert([
                ['agency_client_id' => $c1->id, 'name' => 'Pune Winter Sale Reels Boost', 'platform' => 'Meta / Instagram', 'budget' => 40000, 'spent' => 28400, 'impressions' => 184500, 'clicks' => 6420, 'leads_generated' => 168, 'status' => 'live', 'start_date' => now()->subDays(12)->toDateString(), 'end_date' => now()->addDays(18)->toDateString(), 'created_at' => now(), 'updated_at' => now()],
                ['agency_client_id' => $c2->id, 'name' => 'Dealer Franchise Search Ads', 'platform' => 'Google Ads', 'budget' => 50000, 'spent' => 31200, 'impressions' => 42900, 'clicks' => 2140, 'leads_generated' => 74, 'status' => 'live', 'start_date' => now()->subDays(15)->toDateString(), 'end_date' => now()->addDays(15)->toDateString(), 'created_at' => now(), 'updated_at' => now()],
                ['agency_client_id' => $c3->id, 'name' => 'Launch Teaser Story Ads', 'platform' => 'Meta / Instagram', 'budget' => 20000, 'spent' => 6800, 'impressions' => 51200, 'clicks' => 1890, 'leads_generated' => 43, 'status' => 'live', 'start_date' => now()->subDays(5)->toDateString(), 'end_date' => now()->addDays(25)->toDateString(), 'created_at' => now(), 'updated_at' => now()],
            ]);

            ContentCalendarItem::insert([
                ['agency_client_id' => $c1->id, 'title' => 'Store Walkthrough 30s Reel', 'platform' => 'Instagram', 'content_type' => 'Reel', 'publish_date' => now()->addDays(1)->toDateString(), 'status' => 'scheduled', 'owner' => 'Aarav', 'created_at' => now(), 'updated_at' => now()],
                ['agency_client_id' => $c2->id, 'title' => '5 Tips for Modern Drip Irrigation', 'platform' => 'LinkedIn', 'content_type' => 'Carousel', 'publish_date' => now()->addDays(3)->toDateString(), 'status' => 'design', 'owner' => 'Riya', 'created_at' => now(), 'updated_at' => now()],
                ['agency_client_id' => $c3->id, 'title' => 'Customer Unboxing UGC Video', 'platform' => 'Instagram', 'content_type' => 'Reel', 'publish_date' => now()->addDays(5)->toDateString(), 'status' => 'review', 'owner' => 'Aarav', 'created_at' => now(), 'updated_at' => now()],
                ['agency_client_id' => $c1->id, 'title' => 'New Year Offer Static Ad Set', 'platform' => 'Meta Ads', 'content_type' => 'Ad', 'publish_date' => now()->addDays(6)->toDateString(), 'status' => 'idea', 'owner' => 'Meera', 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        // Seed Appi AI sample chat transcripts
        if (AppiChatLog::count() === 0) {
            AppiChatLog::insert([
                ['session_id' => 'demo-s1', 'topic' => 'manplandx', 'user_message' => 'Can ManPlanDx handle 1,000 BPO seats across 2 cities?', 'bot_reply' => 'Yes! ManPlanDx handles multi-site ODC seat planning, locked Erlang-C formulas, and 52-week LTCP forecasting.', 'ip_address' => '103.21.58.12', 'captured_lead' => true, 'created_at' => now()->subHours(4), 'updated_at' => now()->subHours(4)],
                ['session_id' => 'demo-s2', 'topic' => 'digital-marketing', 'user_message' => 'Do you run Instagram ads and SEO for businesses?', 'bot_reply' => 'Yes! Daxton Digital Marketing Agency manages Instagram Reels, Meta/Google Ads, Technical SEO, and full lead-gen funnels.', 'ip_address' => '122.170.44.9', 'captured_lead' => false, 'created_at' => now()->subHours(2), 'updated_at' => now()->subHours(2)],
                ['session_id' => 'demo-s3', 'topic' => 'offices', 'user_message' => 'Where is your Satara office located?', 'bot_reply' => 'Our Operations Hub is at Office No. 5, Generation Building, Ajinkya Colony, Powai Naka, Satara – 415001.', 'ip_address' => '49.36.112.44', 'captured_lead' => false, 'created_at' => now()->subMinutes(45), 'updated_at' => now()->subMinutes(45)],
            ]);
        }

        // Initial Audit Log entry
        if (AuditLog::count() === 0) {
            AuditLog::create([
                'actor_name' => 'System',
                'action' => 'suite.initialized',
                'target_type' => 'Database',
                'details' => 'Enterprise Admin Suite, Daxfyn Finance Tracker & Digital Marketing Agency Hub seeded in MySQL daxton_itss_test_1.',
                'ip_address' => '127.0.0.1',
            ]);
        }
    }
}
