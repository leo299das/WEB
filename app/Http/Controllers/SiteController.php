<?php

namespace App\Http\Controllers;

use App\Data\DaxtonCatalog;
use App\Models\AppiChatLog;
use App\Models\Blog;
use App\Models\CareerApplication;
use App\Models\Inquiry;
use App\Models\InstagramPost;
use App\Models\JobOpening;
use App\Models\NewsletterSubscriber;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    private function liveCompany(): array
    {
        $company = DaxtonCatalog::company();
        $phone = SiteSetting::getVal('phone');
        $email = SiteSetting::getVal('email');
        $ig = SiteSetting::getVal('instagram_url');
        $li = SiteSetting::getVal('linkedin_url');
        $x = SiteSetting::getVal('x_url');
        $fb = SiteSetting::getVal('facebook_url');
        $banner = SiteSetting::getVal('announcement_banner');

        if ($phone) $company['phone'] = $phone;
        if ($email) $company['email'] = $email;
        if ($ig) $company['socials'][0]['url'] = $ig;
        if ($li) $company['socials'][1]['url'] = $li;
        if ($x) $company['socials'][2]['url'] = $x;
        if ($fb) $company['socials'][3]['url'] = $fb;
        $company['announcement_banner'] = $banner;

        return $company;
    }

    public function home(): View
    {
        $dbGallery = InstagramPost::where('is_visible', true)->orderBy('sort_order')->latest()->get();
        $gallery = $dbGallery->isNotEmpty()
            ? $dbGallery->map(fn ($p) => [
                'image' => $p->image_path,
                'category' => $p->category,
                'caption' => $p->caption,
                'tag' => $p->tag,
                'likes' => $p->likes_label,
                'date' => $p->posted_label,
                'permalink' => $p->permalink ?: 'https://www.instagram.com/daxtonitss',
            ])->all()
            : DaxtonCatalog::instagramGallery();

        return view('pages.home', [
            'company' => $this->liveCompany(),
            'services' => DaxtonCatalog::services(),
            'products' => DaxtonCatalog::products(),
            'smbServices' => DaxtonCatalog::smbServices(),
            'cloudPartners' => DaxtonCatalog::cloudPartners(),
            'caseStudies' => DaxtonCatalog::caseStudies(),
            'gallery' => $gallery,
            'latestBlogs' => Blog::where('status', 'published')->latest('published_at')->take(3)->get(),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', [
            'company' => $this->liveCompany(),
            'cloudPartners' => DaxtonCatalog::cloudPartners(),
            'gallery' => DaxtonCatalog::instagramGallery(),
        ]);
    }

    public function service(string $slug): View
    {
        $services = DaxtonCatalog::services();
        $service = collect($services)->firstWhere('slug', $slug);
        abort_unless($service, 404);

        $currentIndex = collect($services)->search(fn ($s) => $s['slug'] === $slug);
        $nextService = $services[($currentIndex + 1) % count($services)];

        return view('pages.service-detail', [
            'company' => $this->liveCompany(),
            'service' => $service,
            'nextService' => $nextService,
            'allServices' => $services,
        ]);
    }

    public function products(): View
    {
        return view('pages.products', [
            'company' => $this->liveCompany(),
            'products' => DaxtonCatalog::products(),
            'caseStudies' => DaxtonCatalog::caseStudies(),
        ]);
    }

    public function product(string $slug): View
    {
        $products = DaxtonCatalog::products();
        $product = collect($products)->firstWhere('slug', $slug);
        abort_unless($product, 404);

        $currentIndex = collect($products)->search(fn ($p) => $p['slug'] === $slug);
        $nextProduct = $products[($currentIndex + 1) % count($products)];

        return view('pages.product-detail', [
            'company' => $this->liveCompany(),
            'product' => $product,
            'nextProduct' => $nextProduct,
            'allProducts' => $products,
        ]);
    }

    public function smbServices(): View
    {
        return view('pages.smb-services', [
            'company' => $this->liveCompany(),
            'smbServices' => DaxtonCatalog::smbServices(),
        ]);
    }

    public function partners(): View
    {
        return view('pages.partners', [
            'company' => $this->liveCompany(),
            'cloudPartners' => DaxtonCatalog::cloudPartners(),
        ]);
    }

    public function caseStudies(): View
    {
        return view('pages.case-studies', [
            'company' => $this->liveCompany(),
            'caseStudies' => DaxtonCatalog::caseStudies(),
        ]);
    }

    public function blog(): View
    {
        return view('pages.blog', [
            'company' => $this->liveCompany(),
            'blogs' => Blog::where('status', 'published')->latest('published_at')->get(),
        ]);
    }

    public function blogShow(string $slug): View
    {
        $blog = Blog::where('slug', $slug)->where('status', 'published')->firstOrFail();
        $related = Blog::where('status', 'published')->where('id', '!=', $blog->id)->latest('published_at')->take(3)->get();

        return view('pages.blog-show', [
            'company' => $this->liveCompany(),
            'blog' => $blog,
            'related' => $related,
        ]);
    }

    public function careers(): View
    {
        $dbJobs = JobOpening::where('is_active', true)->latest()->get();
        $careers = $dbJobs->isNotEmpty()
            ? $dbJobs->map(fn ($j) => [
                'role' => $j->title,
                'location' => $j->location,
                'type' => $j->type,
                'team' => $j->team,
                'experience' => $j->experience,
                'summary' => $j->summary,
            ])->all()
            : DaxtonCatalog::careers();

        return view('pages.careers', [
            'company' => $this->liveCompany(),
            'careers' => $careers,
            'gallery' => DaxtonCatalog::instagramGallery(),
        ]);
    }

    public function contact(Request $request): View
    {
        return view('pages.contact', [
            'company' => $this->liveCompany(),
            'services' => DaxtonCatalog::services(),
            'products' => DaxtonCatalog::products(),
            'prefillMessage' => $request->query('note', ''),
            'prefillInterest' => $request->query('interest', ''),
            'utmSource' => $request->query('utm_source', ''),
        ]);
    }

    public function submitInquiry(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:32'],
            'company' => ['nullable', 'string', 'max:140'],
            'service_interest' => ['nullable', 'string', 'max:120'],
            'source_page' => ['nullable', 'string', 'max:80'],
            'utm_source' => ['nullable', 'string', 'max:100'],
            'estimated_value' => ['nullable', 'numeric', 'min:0'],
            'message' => ['nullable', 'string', 'max:3000'],
            'metadata' => ['nullable', 'array'],
        ]);

        $inquiry = Inquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'company' => $validated['company'] ?? null,
            'service_interest' => $validated['service_interest'] ?? 'Enterprise AI',
            'source_page' => $validated['source_page'] ?? 'contact',
            'utm_source' => $validated['utm_source'] ?? $request->cookie('utm_source'),
            'estimated_value' => $validated['estimated_value'] ?? null,
            'message' => $validated['message'] ?? null,
            'metadata' => $validated['metadata'] ?? null,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'id' => $inquiry->id,
                'message' => 'Thank you! Our enterprise desk will reach out within one business day.',
            ]);
        }

        return back()->with('success', 'Thank you, ' . $inquiry->name . '. Your inquiry has been logged (#DX-' . str_pad((string) $inquiry->id, 4, '0', STR_PAD_LEFT) . ') and our enterprise desk will reach out shortly.');
    }

    public function submitCareer(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'string', 'max:160'],
            'training_course' => ['nullable', 'string', 'max:120'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['required', 'string', 'max:32'],
            'city' => ['nullable', 'string', 'max:100'],
            'experience' => ['nullable', 'string', 'max:60'],
            'graduation_degree' => ['nullable', 'string', 'max:120'],
            'training_mode' => ['nullable', 'string', 'max:40'],
            'interested_in_ppo' => ['nullable', 'boolean'],
            'portfolio_url' => ['nullable', 'url', 'max:255'],
            'note' => ['nullable', 'string', 'max:2000'],
            'resume' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ]);

        $resumePath = null;
        $resumeOriginal = null;
        if ($request->hasFile('resume')) {
            $file = $request->file('resume');
            $resumeOriginal = $file->getClientOriginalName();
            $resumePath = $file->store('resumes', 'local');
        }

        $app = CareerApplication::create([
            'role' => $validated['role'],
            'training_course' => $validated['training_course'] ?? null,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'city' => $validated['city'] ?? null,
            'experience' => $validated['experience'] ?? null,
            'graduation_degree' => $validated['graduation_degree'] ?? null,
            'training_mode' => $validated['training_mode'] ?? null,
            'interested_in_ppo' => (bool) ($validated['interested_in_ppo'] ?? false),
            'portfolio_url' => $validated['portfolio_url'] ?? null,
            'resume_original_name' => $resumeOriginal,
            'resume_path' => $resumePath,
            'note' => $validated['note'] ?? null,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'id' => $app->id,
                'message' => 'Application received! Our talent team will review your profile.',
            ]);
        }

        return back()->with('success', 'Application received for ' . $app->role . '. We will review your profile and get back to you.');
    }

    public function subscribeNewsletter(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:160'],
            'source' => ['nullable', 'string', 'max:60'],
        ]);

        NewsletterSubscriber::firstOrCreate(
            ['email' => strtolower($validated['email'])],
            ['source' => $validated['source'] ?? 'footer']
        );

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => 'Subscribed to Daxton ITSS engineering dispatches.']);
        }

        return back()->with('newsletter_success', 'You are subscribed to Daxton ITSS updates.');
    }

    /**
     * Upgraded Appi AI v2.0 — live MySQL context, smart intent detection,
     * dynamic follow-up chips & full conversation logging.
     */
    public function appiChat(Request $request): JsonResponse
    {
        $rawMessage = trim((string) $request->input('message', ''));
        $prompt = strtolower($rawMessage);
        $sessionId = (string) ($request->input('session_id') ?: $request->session()->getId());

        $topic = 'general';
        $chips = ['Book a Demo', 'ManPlanDx', 'Digital Marketing', 'Offices'];
        $offerLead = false;

        if (str_contains($prompt, 'digital') || str_contains($prompt, 'marketing') || str_contains($prompt, 'seo') || str_contains($prompt, 'reel') || str_contains($prompt, 'meta ad') || str_contains($prompt, 'google ad') || str_contains($prompt, 'agency')) {
            $topic = 'digital-marketing';
            $reply = 'Yes! **Daxton Digital Marketing Agency** runs full-funnel growth for brands:\n• **Instagram & Social Media** (Reels, carousels, UGC, creator shoots)\n• **Performance Ads** (Meta / Instagram Ads & Google Ads with CPL tracking)\n• **Technical & Local SEO** + conversion-tuned websites\nWant a custom retainer quote?';
            $chips = ['Request Retainer Quote', 'Website Design', 'Instagram @daxtonitss'];
            $offerLead = true;
        } elseif (str_contains($prompt, 'price') || str_contains($prompt, 'cost') || str_contains($prompt, 'quote') || str_contains($prompt, 'budget') || str_contains($prompt, 'demo') || str_contains($prompt, 'callback') || str_contains($prompt, 'roi')) {
            $topic = 'pricing-demo';
            $reply = 'Our engagements are tailored by **seat count, cloud scope, or monthly marketing deliverables**. Try the live **ROI Estimator** on the homepage—or tap **Request Callback** below to drop your details and our Pune/Satara desk will respond within 1 business day.';
            $chips = ['ManPlanDx', 'QualDX', 'Contact Email'];
            $offerLead = true;
        } elseif (str_contains($prompt, 'instagram') || str_contains($prompt, 'social') || str_contains($prompt, 'follow')) {
            $topic = 'instagram';
            $igUrl = SiteSetting::getVal('instagram_url', 'https://www.instagram.com/daxtonitss');
            $reply = "Follow Daxton ITSS on Instagram at **@daxtonitss** ({$igUrl}) for studio life, AI Lab builds, Reels, and product drops. We are also on **LinkedIn**, **X (@DaxtonItssPvt)**, and **Facebook (/daxtonitss)**.";
            $chips = ['Digital Marketing', 'Offices', 'Open Jobs'];
        } elseif (str_contains($prompt, 'address') || str_contains($prompt, 'office') || str_contains($prompt, 'pune') || str_contains($prompt, 'satara') || str_contains($prompt, 'location')) {
            $topic = 'offices';
            $reply = "We operate from two Maharashtra hubs:\n• **Registered HQ (Pune):** Shop No. 6, Bramha Skyone, Sr No. 59/1A, Undri, Mohamadwadi, Pune – 411060\n• **Operations Hub (Satara):** Office No. 5, Generation Building, Ajinkya Colony, Powai Naka, Satara – 415001\nHours: Mon–Sat, 09:30–19:00 IST.";
            $chips = ['Contact Email', 'Book a Demo', 'CIN / GST'];
        } elseif (str_contains($prompt, 'contact') || str_contains($prompt, 'email') || str_contains($prompt, 'phone') || str_contains($prompt, 'call')) {
            $topic = 'contact';
            $email = SiteSetting::getVal('email', 'contact@daxtonitss.com');
            $phone = SiteSetting::getVal('phone', '+91 92092 77079');
            $reply = "Reach our Enterprise Desk directly:\n• **Email:** {$email}\n• **Phone / WhatsApp:** {$phone}\nOr leave your email here and I’ll forward it straight to our Sales Portal!";
            $chips = ['Request Callback', 'Offices', 'Digital Marketing'];
            $offerLead = true;
        } elseif (str_contains($prompt, 'cin') || str_contains($prompt, 'gst') || str_contains($prompt, 'legal') || str_contains($prompt, 'register')) {
            $topic = 'legal';
            $reply = "**Daxton IT Services & Solutions Pvt. Ltd.** (est. 2021)\n• **CIN:** U72900PN2021PTC202497\n• **GSTIN:** 27AAICD6057B1ZS";
            $chips = ['Offices', 'Partners', 'Book a Demo'];
        } elseif (str_contains($prompt, 'manplan') || str_contains($prompt, 'wfm') || str_contains($prompt, 'seat') || str_contains($prompt, 'ltcp')) {
            $topic = 'manplandx';
            $reply = "**ManPlanDx** is our proprietary WFM platform featuring:\n• **52-week LTCP** with attrition & nesting curves\n• **Locked Erlang-C formulas** with audit trails\n• **Multi-site ODC seat gap matrix** & what-if simulations.\nWant a live walkthrough?";
            $chips = ['DaxaTrail', 'QualDX', 'Book a Demo'];
            $offerLead = true;
        } elseif (str_contains($prompt, 'daxatrail') || str_contains($prompt, 'desktop') || str_contains($prompt, 'monitor')) {
            $topic = 'daxatrail';
            $reply = "**DaxaTrail** is zero-lag agent desktop monitoring software automating **4-step Time & Motion studies**, AUX/idle recovery, and **AI face & mobile-phone ODC compliance** checks.";
            $chips = ['ManPlanDx', 'DsynQ 360', 'Book a Demo'];
            $offerLead = true;
        } elseif (str_contains($prompt, 'dsynq') || str_contains($prompt, 'etl') || str_contains($prompt, 'excel')) {
            $topic = 'dsynq-360';
            $reply = "**DsynQ 360** lets ops & finance teams upload Excel straight through schema-validated **ETL** with auto-cleansing, deduplication, and sync to **Snowflake, BigQuery, Redshift, or Azure Synapse**.";
            $chips = ['QualDX', 'Enterprise AI', 'Book a Demo'];
        } elseif (str_contains($prompt, 'qualdx') || str_contains($prompt, 'qa') || str_contains($prompt, 'quality')) {
            $topic = 'qualdx';
            $reply = "**QualDX** (powered by Appi AI) automates transaction quality across **calls, emails & tickets**, detects fatal/non-fatal defects, quantifies **financial defect loss**, and drives **Training Need Analysis (TNA)**.";
            $chips = ['ManPlanDx', 'Enterprise AI', 'Book a Demo'];
            $offerLead = true;
        } elseif (str_contains($prompt, 'career') || str_contains($prompt, 'job') || str_contains($prompt, 'intern') || str_contains($prompt, 'hiring') || str_contains($prompt, 'apply')) {
            $topic = 'careers';
            $roles = JobOpening::where('is_active', true)->pluck('title')->take(4);
            $roleList = $roles->isNotEmpty()
                ? $roles->map(fn ($r) => "• {$r}")->implode("\n")
                : "• Senior Laravel Engineer\n• AI / LLM Engineer\n• Daxton Academy Intern";
            $reply = "We are actively hiring (**live from our database**):\n{$roleList}\nVisit **/careers** to upload your PDF resume directly!";
            $chips = ['Offices', 'Instagram @daxtonitss', 'Digital Marketing'];
        } elseif (str_contains($prompt, 'blog') || str_contains($prompt, 'article') || str_contains($prompt, 'news')) {
            $topic = 'blogs';
            $posts = Blog::where('status', 'published')->latest('published_at')->take(3)->pluck('title');
            $list = $posts->isNotEmpty()
                ? $posts->map(fn ($t) => "• {$t}")->implode("\n")
                : '• Governed 52-Week Capacity Planning';
            $reply = "Latest published dispatches on **/blog**:\n{$list}";
            $chips = ['ManPlanDx', 'Digital Marketing', 'Book a Demo'];
        } elseif (str_contains($prompt, 'partner') || str_contains($prompt, 'sumwave') || str_contains($prompt, 'aws') || str_contains($prompt, 'azure') || str_contains($prompt, 'gcp')) {
            $topic = 'partners';
            $reply = "We engineer natively on **AWS, Google Cloud, and Microsoft Azure**, and partner strategically with **Sumwave** (https://sumwave.ai) for global Enterprise AI & Workforce Intelligence deployments.";
            $chips = ['Enterprise AI', 'ManPlanDx', 'Book a Demo'];
        } else {
            $reply = "I’m **Appi AI v2**, connected live to Daxton ITSS. Ask me about:\n• **SaaS Suite** (ManPlanDx, DaxaTrail, DsynQ 360, QualDX)\n• **Digital Marketing Agency** (Reels, Meta/Google Ads, SEO)\n• **Live Open Jobs**, **Latest Blogs**, **Offices**, or **@daxtonitss Instagram**!";
            $chips = ['Digital Marketing', 'ManPlanDx', 'Open Jobs', 'Book a Demo'];
        }

        if ($rawMessage !== '') {
            AppiChatLog::create([
                'session_id' => $sessionId,
                'topic' => $topic,
                'user_message' => $rawMessage,
                'bot_reply' => strip_tags($reply),
                'ip_address' => $request->ip(),
                'captured_lead' => false,
            ]);
        }

        return response()->json([
            'reply' => $reply,
            'topic' => $topic,
            'chips' => $chips,
            'offer_lead' => $offerLead,
            'timestamp' => now('Asia/Kolkata')->format('H:i') . ' IST',
        ]);
    }

    public function appiLeadCapture(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:32'],
            'service_interest' => ['nullable', 'string', 'max:120'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $inquiry = Inquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'service_interest' => $validated['service_interest'] ?? 'Appi AI Callback',
            'source_page' => 'appi-ai',
            'utm_source' => 'appi-ai-drawer',
            'message' => 'Captured inline via Appi AI v2 assistant drawer.',
        ]);

        if (! empty($validated['session_id'])) {
            AppiChatLog::where('session_id', $validated['session_id'])->update(['captured_lead' => true]);
        }

        return response()->json([
            'ok' => true,
            'message' => "Got it, {$inquiry->name}! Logged as #DX-{$inquiry->id}. Our team will reach out shortly.",
        ]);
    }
}
