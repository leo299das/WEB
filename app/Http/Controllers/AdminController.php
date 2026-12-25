<?php

namespace App\Http\Controllers;

use App\Models\AgencyCampaign;
use App\Models\AgencyClient;
use App\Models\AiBuilder;
use App\Models\AiEvaluation;
use App\Models\AppiChatLog;
use App\Models\AuditLog;
use App\Models\Blog;
use App\Models\CareerApplication;
use App\Models\Expense;
use App\Models\Inquiry;
use App\Models\InstagramPost;
use App\Models\JobOpening;
use App\Models\NewsletterSubscriber;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt([...$credentials, 'is_active' => true], $request->boolean('remember'))) {
            $request->session()->regenerate();
            AuditLog::record('auth.login', 'User', Auth::id(), 'Signed into Admin Portal.');
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()
            ->withErrors(['email' => 'Invalid credentials or deactivated account.'])
            ->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        AuditLog::record('auth.logout', 'User', Auth::id(), 'Signed out.');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login')->with('success', 'Signed out safely.');
    }

    public function dashboard(Request $request): View
    {
        $tab = $request->query('tab', 'overview');
        $q = trim((string) $request->query('q', ''));
        $viewMode = $request->query('view', 'kanban'); // kanban | table

        $inquiries = Inquiry::query()
            ->when($q, fn ($query) => $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%$q%")
                    ->orWhere('email', 'like', "%$q%")
                    ->orWhere('company', 'like', "%$q%")
                    ->orWhere('service_interest', 'like', "%$q%");
            }))
            ->latest()
            ->get();

        $applications = CareerApplication::query()
            ->when($q, fn ($query) => $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%$q%")
                    ->orWhere('email', 'like', "%$q%")
                    ->orWhere('role', 'like', "%$q%")
                    ->orWhere('city', 'like', "%$q%");
            }))
            ->latest()
            ->get();

        $trashedInquiries = Inquiry::onlyTrashed()->latest('deleted_at')->get();
        $trashedApplications = CareerApplication::onlyTrashed()->latest('deleted_at')->get();
        $evaluations = AiEvaluation::latest()->get();
        $builders = AiBuilder::latest()->get();
        $subscribers = NewsletterSubscriber::latest()->get();
        $chatLogs = AppiChatLog::latest()->take(80)->get();
        $teamNames = User::where('is_active', true)->pluck('name');

        // Analytics datasets (for Chart.js)
        $incomeTotal = (float) Expense::where('type', 'income')->sum('amount');
        $expenseTotal = (float) Expense::where('type', 'expense')->sum('amount');
        $pipelineValue = (float) Inquiry::whereNotIn('status', ['closed'])->sum('estimated_value');
        $agencyRetainer = (float) AgencyClient::where('status', 'active')->sum('monthly_retainer');
        $agencyLeads = (int) AgencyCampaign::sum('leads_generated');

        $sourceBreakdown = Inquiry::selectRaw('source_page, COUNT(*) as total')
            ->groupBy('source_page')
            ->pluck('total', 'source_page');

        $statusBreakdown = Inquiry::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $topicBreakdown = AppiChatLog::selectRaw('topic, COUNT(*) as total')
            ->groupBy('topic')
            ->orderByDesc('total')
            ->take(6)
            ->pluck('total', 'topic');

        $stats = [
            'inquiries' => Inquiry::count(),
            'inquiries_new' => Inquiry::where('status', 'new')->count(),
            'applications' => CareerApplication::count(),
            'evaluations' => AiEvaluation::count(),
            'builders' => AiBuilder::count(),
            'blogs' => Blog::count(),
            'jobs' => JobOpening::where('is_active', true)->count(),
            'subscribers' => NewsletterSubscriber::count(),
            'chats' => AppiChatLog::count(),
            'trash' => $trashedInquiries->count() + $trashedApplications->count(),
            'income' => $incomeTotal,
            'expense' => $expenseTotal,
            'net' => $incomeTotal - $expenseTotal,
            'pipeline_value' => $pipelineValue,
            'agency_retainer' => $agencyRetainer,
            'agency_leads' => $agencyLeads,
        ];

        return view('admin.dashboard', compact(
            'tab', 'q', 'viewMode', 'inquiries', 'applications',
            'trashedInquiries', 'trashedApplications', 'evaluations',
            'builders', 'subscribers', 'chatLogs', 'teamNames',
            'stats', 'sourceBreakdown', 'statusBreakdown', 'topicBreakdown'
        ));
    }

    // ---- Inquiries (Kanban + Create + Update + Notes + Trash) ----
    public function storeInquiry(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:32'],
            'company' => ['nullable', 'string', 'max:140'],
            'service_interest' => ['required', 'string', 'max:120'],
            'source_page' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:new,contacted,qualified,won,closed'],
            'assigned_to' => ['nullable', 'string', 'max:120'],
            'follow_up_date' => ['nullable', 'date'],
            'estimated_value' => ['nullable', 'numeric', 'min:0'],
            'message' => ['nullable', 'string', 'max:3000'],
            'internal_notes' => ['nullable', 'string', 'max:3000'],
        ]);
        $inq = Inquiry::create([
            ...$validated,
            'source_page' => $validated['source_page'] ?: 'admin',
        ]);
        AuditLog::record('inquiry.created', 'Inquiry', $inq->id, "Manually added {$inq->name}");
        return back()->with('success', "Lead '{$inq->name}' created.");
    }

    public function updateInquiryStatus(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,contacted,qualified,won,closed'],
        ]);
        $inquiry->update($validated);
        AuditLog::record('inquiry.status', 'Inquiry', $inquiry->id, "Moved {$inquiry->name} to {$validated['status']}");
        return back()->with('success', "Inquiry #DX-{$inquiry->id} moved to " . strtoupper($validated['status']) . '.');
    }

    public function updateInquiryMeta(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['nullable', 'in:new,contacted,qualified,won,closed'],
            'assigned_to' => ['nullable', 'string', 'max:120'],
            'follow_up_date' => ['nullable', 'date'],
            'estimated_value' => ['nullable', 'numeric', 'min:0'],
            'internal_notes' => ['nullable', 'string', 'max:4000'],
        ]);
        $inquiry->update(array_filter($validated, fn ($v) => $v !== null || $v === ''));
        AuditLog::record('inquiry.updated', 'Inquiry', $inquiry->id, "Updated notes/follow-up for {$inquiry->name}");
        return back()->with('success', "Updated lead record for {$inquiry->name}.");
    }

    public function deleteInquiry(Inquiry $inquiry): RedirectResponse
    {
        $inquiry->delete();
        AuditLog::record('inquiry.trashed', 'Inquiry', $inquiry->id, "Moved {$inquiry->name} to Trash");
        return back()->with('success', 'Inquiry moved to Trash (can be restored anytime).');
    }

    public function restoreInquiry(int $id): RedirectResponse
    {
        $inq = Inquiry::onlyTrashed()->findOrFail($id);
        $inq->restore();
        AuditLog::record('inquiry.restored', 'Inquiry', $id, "Restored {$inq->name}");
        return back()->with('success', "Restored inquiry for {$inq->name}.");
    }

    public function forceDeleteInquiry(int $id): RedirectResponse
    {
        $inq = Inquiry::onlyTrashed()->findOrFail($id);
        $name = $inq->name;
        $inq->forceDelete();
        AuditLog::record('inquiry.purged', 'Inquiry', $id, "Permanently deleted {$name}");
        return back()->with('success', "Permanently deleted inquiry for {$name}.");
    }

    // ---- Career Applications (Create + Full Update + Score + Private Resume + Trash) ----
    public function storeApplication(Request $request): RedirectResponse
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
            'portfolio_url' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:received,shortlisted,interviewed,hired,rejected'],
            'interview_score' => ['nullable', 'integer', 'min:1', 'max:5'],
            'interviewer_notes' => ['nullable', 'string', 'max:3000'],
        ]);
        $app = CareerApplication::create([
            ...$validated,
            'interested_in_ppo' => (bool) ($validated['interested_in_ppo'] ?? false),
        ]);
        AuditLog::record('application.created', 'CareerApplication', $app->id, "Added {$app->name}");
        return back()->with('success', "Application for '{$app->name}' created.");
    }

    public function updateApplicationStatus(Request $request, CareerApplication $application): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:received,shortlisted,interviewed,hired,rejected'],
        ]);
        $application->update($validated);
        AuditLog::record('application.status', 'CareerApplication', $application->id, "{$application->name} → {$validated['status']}");
        return back()->with('success', "Application for {$application->name} updated to " . strtoupper($validated['status']) . '.');
    }

    public function updateApplicationMeta(Request $request, CareerApplication $application): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:32'],
            'role' => ['nullable', 'string', 'max:160'],
            'city' => ['nullable', 'string', 'max:100'],
            'experience' => ['nullable', 'string', 'max:60'],
            'graduation_degree' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', 'in:received,shortlisted,interviewed,hired,rejected'],
            'interview_score' => ['nullable', 'integer', 'min:1', 'max:5'],
            'interview_at' => ['nullable', 'date'],
            'interviewer_notes' => ['nullable', 'string', 'max:3000'],
        ]);
        $application->update(array_filter($validated, fn ($v) => $v !== null));
        AuditLog::record('application.updated', 'CareerApplication', $application->id, "Updated {$application->name}");
        return back()->with('success', "Saved evaluation for {$application->name}.");
    }

    public function forceDeleteApplication(int $id): RedirectResponse
    {
        $app = CareerApplication::onlyTrashed()->findOrFail($id);
        $name = $app->name;
        $app->forceDelete();
        AuditLog::record('application.purged', 'CareerApplication', $id, "Permanently deleted {$name}");
        return back()->with('success', "Permanently deleted application for {$name}.");
    }

    public function downloadResume(CareerApplication $application)
    {
        abort_unless($application->resume_path && Storage::disk('local')->exists($application->resume_path), 404, 'Resume file not uploaded yet.');
        AuditLog::record('resume.downloaded', 'CareerApplication', $application->id, "Downloaded {$application->resume_original_name}");
        return Storage::disk('local')->download($application->resume_path, $application->resume_original_name ?: 'resume.pdf');
    }

    public function deleteApplication(CareerApplication $application): RedirectResponse
    {
        $application->delete();
        AuditLog::record('application.trashed', 'CareerApplication', $application->id, "Moved {$application->name} to Trash");
        return back()->with('success', 'Application moved to Trash.');
    }

    public function restoreApplication(int $id): RedirectResponse
    {
        $app = CareerApplication::onlyTrashed()->findOrFail($id);
        $app->restore();
        AuditLog::record('application.restored', 'CareerApplication', $id, "Restored {$app->name}");
        return back()->with('success', "Restored application for {$app->name}.");
    }

    // ---- AI Evaluations CRUD ----
    public function storeEvaluation(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:32'],
            'designation' => ['nullable', 'string', 'max:120'],
            'experience_years' => ['nullable', 'string', 'max:40'],
            'ai_score' => ['required', 'integer', 'min:0', 'max:100'],
            'ip_location' => ['nullable', 'string', 'max:100'],
            'utr_number' => ['nullable', 'string', 'max:80'],
            'payment_status' => ['required', 'in:pending,verified,failed'],
            'suitability_summary' => ['nullable', 'string', 'max:2000'],
        ]);
        $ev = AiEvaluation::create($validated);
        AuditLog::record('ai_eval.created', 'AiEvaluation', $ev->id, $ev->name);
        return back()->with('success', "AI Evaluation for '{$ev->name}' created.");
    }

    public function updateEvaluation(Request $request, AiEvaluation $evaluation): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:32'],
            'designation' => ['nullable', 'string', 'max:120'],
            'experience_years' => ['nullable', 'string', 'max:40'],
            'ai_score' => ['required', 'integer', 'min:0', 'max:100'],
            'utr_number' => ['nullable', 'string', 'max:80'],
            'payment_status' => ['required', 'in:pending,verified,failed'],
            'suitability_summary' => ['nullable', 'string', 'max:2000'],
        ]);
        $evaluation->update($validated);
        AuditLog::record('ai_eval.updated', 'AiEvaluation', $evaluation->id, $evaluation->name);
        return back()->with('success', "AI Evaluation for '{$evaluation->name}' updated.");
    }

    public function deleteEvaluation(AiEvaluation $evaluation): RedirectResponse
    {
        AuditLog::record('ai_eval.deleted', 'AiEvaluation', $evaluation->id, $evaluation->name);
        $evaluation->delete();
        return back()->with('success', 'AI Evaluation deleted.');
    }

    public function verifyEvaluation(AiEvaluation $evaluation): RedirectResponse
    {
        $evaluation->update(['payment_status' => 'verified']);
        AuditLog::record('ai_eval.verified', 'AiEvaluation', $evaluation->id, "UTR {$evaluation->utr_number} verified");
        return back()->with('success', "UTR verified for {$evaluation->name} (AI Evaluation).");
    }

    // ---- AI Builders CRUD ----
    public function storeBuilder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:32'],
            'target_role' => ['required', 'string', 'max:140'],
            'utr_number' => ['nullable', 'string', 'max:80'],
            'payment_status' => ['required', 'in:pending,verified'],
            'status' => ['required', 'in:draft,generated,verified'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);
        $b = AiBuilder::create($validated);
        AuditLog::record('ai_builder.created', 'AiBuilder', $b->id, $b->name);
        return back()->with('success', "AI Builder record for '{$b->name}' created.");
    }

    public function updateBuilder(Request $request, AiBuilder $builder): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:32'],
            'target_role' => ['required', 'string', 'max:140'],
            'utr_number' => ['nullable', 'string', 'max:80'],
            'payment_status' => ['required', 'in:pending,verified'],
            'status' => ['required', 'in:draft,generated,verified'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);
        $builder->update($validated);
        AuditLog::record('ai_builder.updated', 'AiBuilder', $builder->id, $builder->name);
        return back()->with('success', "AI Builder record for '{$builder->name}' updated.");
    }

    public function deleteBuilder(AiBuilder $builder): RedirectResponse
    {
        AuditLog::record('ai_builder.deleted', 'AiBuilder', $builder->id, $builder->name);
        $builder->delete();
        return back()->with('success', 'AI Builder record deleted.');
    }

    public function verifyBuilder(AiBuilder $builder): RedirectResponse
    {
        $builder->update(['payment_status' => 'verified', 'status' => 'verified']);
        AuditLog::record('ai_builder.verified', 'AiBuilder', $builder->id, "UTR {$builder->utr_number} verified");
        return back()->with('success', "UTR verified for {$builder->name} (AI Resume Builder).");
    }

    // ---- Appi AI Chat Logs CRUD ----
    public function storeChatLog(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'topic' => ['required', 'string', 'max:80'],
            'user_message' => ['required', 'string', 'max:2000'],
            'bot_reply' => ['required', 'string', 'max:4000'],
            'captured_lead' => ['nullable', 'boolean'],
        ]);
        AppiChatLog::create([
            ...$validated,
            'session_id' => 'admin-' . Str::random(8),
            'ip_address' => $request->ip(),
            'captured_lead' => (bool) ($validated['captured_lead'] ?? false),
        ]);
        return back()->with('success', 'Chat log / Q&A entry created.');
    }

    public function updateChatLog(Request $request, AppiChatLog $chatLog): RedirectResponse
    {
        $validated = $request->validate([
            'topic' => ['required', 'string', 'max:80'],
            'user_message' => ['required', 'string', 'max:2000'],
            'bot_reply' => ['required', 'string', 'max:4000'],
            'captured_lead' => ['nullable', 'boolean'],
        ]);
        $chatLog->update([
            ...$validated,
            'captured_lead' => (bool) ($validated['captured_lead'] ?? false),
        ]);
        return back()->with('success', 'Chat log updated.');
    }

    public function deleteChatLog(AppiChatLog $chatLog): RedirectResponse
    {
        $chatLog->delete();
        return back()->with('success', 'Chat log deleted.');
    }

    // ---- Subscribers CRUD ----
    public function storeSubscriber(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:160', 'unique:newsletter_subscribers,email'],
            'source' => ['nullable', 'string', 'max:60'],
        ]);
        NewsletterSubscriber::create([
            'email' => strtolower($validated['email']),
            'source' => $validated['source'] ?: 'admin',
        ]);
        return back()->with('success', 'Subscriber added.');
    }

    public function updateSubscriber(Request $request, NewsletterSubscriber $subscriber): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:160', 'unique:newsletter_subscribers,email,' . $subscriber->id],
            'source' => ['nullable', 'string', 'max:60'],
        ]);
        $subscriber->update(['email' => strtolower($validated['email']), 'source' => $validated['source'] ?: 'footer']);
        return back()->with('success', 'Subscriber updated.');
    }

    public function deleteSubscriber(NewsletterSubscriber $subscriber): RedirectResponse
    {
        $subscriber->delete();
        return back()->with('success', 'Subscriber removed.');
    }

    // ---- CSV Exports ----
    public function exportInquiries(): StreamedResponse
    {
        AuditLog::record('export.inquiries', 'Inquiry', null, 'Exported inquiries CSV');
        $rows = Inquiry::latest()->get();
        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Name', 'Email', 'Phone', 'Company', 'Interest', 'Source', 'UTM', 'Status', 'Owner', 'Est Value (INR)', 'Follow Up', 'Message', 'Notes', 'Created At']);
            foreach ($rows as $r) {
                fputcsv($out, [
                    $r->id, $r->name, $r->email, $r->phone, $r->company, $r->service_interest,
                    $r->source_page, $r->utm_source, $r->status, $r->assigned_to, $r->estimated_value,
                    $r->follow_up_date?->toDateString(), $r->message, $r->internal_notes,
                    $r->created_at?->toDateTimeString(),
                ]);
            }
            fclose($out);
        }, 'daxton-inquiries-' . date('Y-m-d') . '.csv', ['Content-Type' => 'text/csv']);
    }

    public function exportApplications(): StreamedResponse
    {
        AuditLog::record('export.applications', 'CareerApplication', null, 'Exported applications CSV');
        $rows = CareerApplication::latest()->get();
        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Role', 'Course', 'Name', 'Email', 'Phone', 'City', 'Exp', 'Degree', 'Mode', 'PPO', 'Score', 'Status', 'Portfolio', 'Notes', 'Created At']);
            foreach ($rows as $r) {
                fputcsv($out, [
                    $r->id, $r->role, $r->training_course, $r->name, $r->email, $r->phone,
                    $r->city, $r->experience, $r->graduation_degree, $r->training_mode,
                    $r->interested_in_ppo ? 'Yes' : 'No', $r->interview_score, $r->status,
                    $r->portfolio_url, $r->interviewer_notes, $r->created_at?->toDateTimeString(),
                ]);
            }
            fclose($out);
        }, 'daxton-applications-' . date('Y-m-d') . '.csv', ['Content-Type' => 'text/csv']);
    }

    // ---- Blogs CMS ----
    public function blogs(): View
    {
        return view('admin.blogs', ['blogs' => Blog::latest()->get()]);
    }

    public function storeBlog(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:80'],
            'cover_image' => ['nullable', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:400'],
            'content' => ['required', 'string'],
            'status' => ['required', 'in:draft,published'],
        ]);
        $slug = Str::slug($validated['title']);
        if (Blog::where('slug', $slug)->exists()) {
            $slug .= '-' . Str::lower(Str::random(4));
        }
        $blog = Blog::create([
            ...$validated,
            'slug' => $slug,
            'published_at' => $validated['status'] === 'published' ? now() : null,
        ]);
        AuditLog::record('blog.created', 'Blog', $blog->id, $blog->title);
        return back()->with('success', 'Blog post saved to MySQL.');
    }

    public function updateBlog(Request $request, Blog $blog): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:80'],
            'cover_image' => ['nullable', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:400'],
            'content' => ['required', 'string'],
            'status' => ['required', 'in:draft,published'],
        ]);
        $blog->update([
            ...$validated,
            'published_at' => $validated['status'] === 'published' ? ($blog->published_at ?? now()) : null,
        ]);
        AuditLog::record('blog.updated', 'Blog', $blog->id, $blog->title);
        return back()->with('success', "Blog '{$blog->title}' updated.");
    }

    public function toggleBlogStatus(Blog $blog): RedirectResponse
    {
        $next = $blog->status === 'published' ? 'draft' : 'published';
        $blog->update(['status' => $next, 'published_at' => $next === 'published' ? ($blog->published_at ?? now()) : null]);
        AuditLog::record('blog.toggled', 'Blog', $blog->id, "{$blog->title} → {$next}");
        return back()->with('success', "Blog status changed to " . strtoupper($next) . '.');
    }

    public function deleteBlog(Blog $blog): RedirectResponse
    {
        AuditLog::record('blog.deleted', 'Blog', $blog->id, $blog->title);
        $blog->delete();
        return back()->with('success', 'Blog post deleted.');
    }

    // ---- Dynamic Job Openings Manager ----
    public function jobs(): View
    {
        return view('admin.jobs', ['jobs' => JobOpening::latest()->get()]);
    }

    public function storeJob(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'team' => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:120'],
            'type' => ['required', 'string', 'max:60'],
            'experience' => ['nullable', 'string', 'max:60'],
            'summary' => ['required', 'string', 'max:1500'],
        ]);
        $job = JobOpening::create([...$validated, 'is_active' => true]);
        AuditLog::record('job.created', 'JobOpening', $job->id, $job->title);
        return back()->with('success', "Job opening '{$job->title}' published live on /careers.");
    }

    public function updateJob(Request $request, JobOpening $job): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'team' => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:120'],
            'type' => ['required', 'string', 'max:60'],
            'experience' => ['nullable', 'string', 'max:60'],
            'summary' => ['required', 'string', 'max:1500'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $job->update([
            ...$validated,
            'is_active' => $request->boolean('is_active'),
        ]);
        AuditLog::record('job.updated', 'JobOpening', $job->id, $job->title);
        return back()->with('success', "Job '{$job->title}' updated.");
    }

    public function toggleJob(JobOpening $job): RedirectResponse
    {
        $job->update(['is_active' => ! $job->is_active]);
        AuditLog::record('job.toggled', 'JobOpening', $job->id, "{$job->title} active=" . ($job->is_active ? '1' : '0'));
        return back()->with('success', "Job '{$job->title}' updated.");
    }

    public function deleteJob(JobOpening $job): RedirectResponse
    {
        AuditLog::record('job.deleted', 'JobOpening', $job->id, $job->title);
        $job->delete();
        return back()->with('success', 'Job opening removed.');
    }

    // ---- Instagram Gallery Manager ----
    public function instagram(): View
    {
        return view('admin.instagram', ['posts' => InstagramPost::orderBy('sort_order')->latest()->get()]);
    }

    public function storeInstagram(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'image_file' => ['nullable', 'image', 'max:4096'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:60'],
            'tag' => ['required', 'string', 'max:40'],
            'caption' => ['required', 'string', 'max:600'],
            'likes_label' => ['nullable', 'string', 'max:20'],
            'posted_label' => ['nullable', 'string', 'max:40'],
            'permalink' => ['nullable', 'url', 'max:255'],
        ]);

        $imgPath = $validated['image_path'] ?: '/images/team-studio.jpg';
        if ($request->hasFile('image_file')) {
            $stored = $request->file('image_file')->store('instagram', 'public');
            $imgPath = '/storage/' . $stored;
        }

        $post = InstagramPost::create([
            'image_path' => $imgPath,
            'category' => $validated['category'],
            'tag' => strtoupper($validated['tag']),
            'caption' => $validated['caption'],
            'likes_label' => $validated['likes_label'] ?: '0',
            'posted_label' => $validated['posted_label'] ?: 'Just now',
            'permalink' => $validated['permalink'] ?: 'https://www.instagram.com/daxtonitss',
            'sort_order' => (int) InstagramPost::max('sort_order') + 1,
            'is_visible' => true,
        ]);
        AuditLog::record('instagram.created', 'InstagramPost', $post->id, $post->tag);
        return back()->with('success', 'Instagram post added to homepage gallery.');
    }

    public function updateInstagram(Request $request, InstagramPost $post): RedirectResponse
    {
        $validated = $request->validate([
            'image_file' => ['nullable', 'image', 'max:4096'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:60'],
            'tag' => ['required', 'string', 'max:40'],
            'caption' => ['required', 'string', 'max:600'],
            'likes_label' => ['nullable', 'string', 'max:20'],
            'posted_label' => ['nullable', 'string', 'max:40'],
            'permalink' => ['nullable', 'url', 'max:255'],
            'is_visible' => ['nullable', 'boolean'],
        ]);
        $imgPath = $validated['image_path'] ?: $post->image_path;
        if ($request->hasFile('image_file')) {
            $imgPath = '/storage/' . $request->file('image_file')->store('instagram', 'public');
        }
        $post->update([
            'image_path' => $imgPath,
            'category' => $validated['category'],
            'tag' => strtoupper($validated['tag']),
            'caption' => $validated['caption'],
            'likes_label' => $validated['likes_label'] ?: $post->likes_label,
            'posted_label' => $validated['posted_label'] ?: $post->posted_label,
            'permalink' => $validated['permalink'] ?: $post->permalink,
            'is_visible' => $request->boolean('is_visible'),
        ]);
        AuditLog::record('instagram.updated', 'InstagramPost', $post->id, $post->tag);
        return back()->with('success', 'Instagram post updated.');
    }

    public function toggleInstagram(InstagramPost $post): RedirectResponse
    {
        $post->update(['is_visible' => ! $post->is_visible]);
        return back()->with('success', 'Gallery post visibility updated.');
    }

    public function deleteInstagram(InstagramPost $post): RedirectResponse
    {
        $post->delete();
        AuditLog::record('instagram.deleted', 'InstagramPost', $post->id);
        return back()->with('success', 'Instagram post removed.');
    }

    // ---- Site Settings & Password Change ----
    public function settings(): View
    {
        $settings = SiteSetting::pluck('value', 'key');
        return view('admin.settings', compact('settings'));
    }

    public function saveSettings(Request $request): RedirectResponse
    {
        $keys = [
            'phone', 'email', 'instagram_url', 'linkedin_url',
            'x_url', 'facebook_url', 'announcement_banner',
            'monthly_expense_budget', 'pune_hours', 'satara_hours',
        ];
        foreach ($keys as $k) {
            if ($request->has($k)) {
                SiteSetting::setVal($k, $request->input($k));
            }
        }
        AuditLog::record('settings.updated', 'SiteSetting', null, 'Updated global site settings');
        return back()->with('success', 'Site settings saved and applied live across the website.');
    }

    public function changePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
        $user = Auth::user();
        if (! Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Current password does not match.']);
        }
        $user->update(['password' => Hash::make($validated['new_password'])]);
        AuditLog::record('auth.password_changed', 'User', $user->id, 'Changed own password');
        return back()->with('success', 'Password updated successfully.');
    }

    // ---- Team / RBAC Management ----
    public function team(): View
    {
        return view('admin.team', ['users' => User::orderBy('id')->get()]);
    }

    public function storeTeamUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'unique:users,email'],
            'role' => ['required', 'in:super_admin,sales,hr,marketing'],
            'password' => ['required', 'string', 'min:6'],
        ]);
        $u = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'is_active' => true,
        ]);
        AuditLog::record('team.created', 'User', $u->id, "{$u->name} ({$u->role})");
        return back()->with('success', "Team member {$u->name} added with role {$u->role}.");
    }

    public function updateTeamUser(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'role' => ['required', 'in:super_admin,sales,hr,marketing'],
            'new_password' => ['nullable', 'string', 'min:6'],
        ]);
        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
        ];
        if (! empty($validated['new_password'])) {
            $data['password'] = Hash::make($validated['new_password']);
        }
        $user->update($data);
        AuditLog::record('team.updated', 'User', $user->id, "{$user->email} ({$user->role})");
        return back()->with('success', "Updated team member {$user->name}.");
    }

    public function deleteTeamUser(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('success', 'Cannot delete your own active account.');
        }
        $name = $user->name;
        $user->delete();
        AuditLog::record('team.deleted', 'User', $user->id, "Deleted {$name}");
        return back()->with('success', "Deleted team member {$name}.");
    }

    public function toggleTeamUser(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('success', 'Cannot deactivate your own active session.');
        }
        $user->update(['is_active' => ! $user->is_active]);
        AuditLog::record('team.toggled', 'User', $user->id, "{$user->email} active=" . ($user->is_active ? '1' : '0'));
        return back()->with('success', "Account status updated for {$user->name}.");
    }

    // ---- Audit Logs ----
    public function auditLogs(): View
    {
        return view('admin.audit-logs', ['logs' => AuditLog::latest()->take(150)->get()]);
    }

    public function deleteAuditLog(AuditLog $log): RedirectResponse
    {
        $log->delete();
        return back()->with('success', 'Audit log entry deleted.');
    }

    public function clearAuditLogs(): RedirectResponse
    {
        AuditLog::truncate();
        AuditLog::record('audit.cleared', 'AuditLog', null, 'Cleared audit log history');
        return back()->with('success', 'Audit logs cleared.');
    }
}
