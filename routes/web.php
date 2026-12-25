<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AgencyController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\FinanceForecastController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// Public Website Routes
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/about', [SiteController::class, 'about'])->name('about');
Route::get('/services/{slug}', [SiteController::class, 'service'])->name('services.show');
Route::get('/products', [SiteController::class, 'products'])->name('products.index');
Route::get('/products/{slug}', [SiteController::class, 'product'])->name('products.show');
Route::get('/additional-services', [SiteController::class, 'smbServices'])->name('smb.index');
Route::get('/partners', [SiteController::class, 'partners'])->name('partners');
Route::get('/case-studies', [SiteController::class, 'caseStudies'])->name('case-studies');
Route::get('/blog', [SiteController::class, 'blog'])->name('blog.index');
Route::get('/blog/{slug}', [SiteController::class, 'blogShow'])->name('blog.show');
Route::get('/careers', [SiteController::class, 'careers'])->name('careers');
Route::get('/contact', [SiteController::class, 'contact'])->name('contact');

// Alias routes matching existing daxtonitss.com sitemap URLs
Route::redirect('/website-development', '/additional-services#website-development');
Route::redirect('/digital-marketing', '/additional-services#digital-marketing');
Route::redirect('/customer-software-development', '/additional-services#custom-software-development');
Route::redirect('/managed-it-support', '/additional-services#managed-it-support');
Route::redirect('/it-consulting', '/additional-services#it-consulting');

// Functional public backend endpoints (MySQL backed)
Route::post('/contact', [SiteController::class, 'submitInquiry'])->name('contact.submit');
Route::post('/careers/apply', [SiteController::class, 'submitCareer'])->name('careers.apply');
Route::post('/newsletter', [SiteController::class, 'subscribeNewsletter'])->name('newsletter.subscribe');
Route::post('/api/appi-chat', [SiteController::class, 'appiChat'])->name('api.appi-chat');
Route::post('/api/appi-lead', [SiteController::class, 'appiLeadCapture'])->name('api.appi-lead');
Route::post('/api/inquiry', [SiteController::class, 'submitInquiry'])->name('api.inquiry');

// Protected Enterprise Admin Suite — FULL CRUD EVERY SECTION (MySQL backed)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminController::class, 'login'])->name('login.submit');

    Route::middleware('auth')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

        // Inquiries (C/R/U/D + Trash)
        Route::post('/inquiries', [AdminController::class, 'storeInquiry'])->name('inquiries.store');
        Route::patch('/inquiries/{inquiry}/status', [AdminController::class, 'updateInquiryStatus'])->name('inquiries.status');
        Route::patch('/inquiries/{inquiry}/meta', [AdminController::class, 'updateInquiryMeta'])->name('inquiries.meta');
        Route::delete('/inquiries/{inquiry}', [AdminController::class, 'deleteInquiry'])->name('inquiries.delete');
        Route::post('/inquiries/{id}/restore', [AdminController::class, 'restoreInquiry'])->name('inquiries.restore');
        Route::delete('/inquiries/{id}/force', [AdminController::class, 'forceDeleteInquiry'])->name('inquiries.force');
        Route::get('/export/inquiries', [AdminController::class, 'exportInquiries'])->name('export.inquiries');

        // Career Applications (C/R/U/D + Resume + Trash)
        Route::post('/applications', [AdminController::class, 'storeApplication'])->name('applications.store');
        Route::patch('/applications/{application}/status', [AdminController::class, 'updateApplicationStatus'])->name('applications.status');
        Route::patch('/applications/{application}/meta', [AdminController::class, 'updateApplicationMeta'])->name('applications.meta');
        Route::get('/applications/{application}/resume', [AdminController::class, 'downloadResume'])->name('applications.resume');
        Route::delete('/applications/{application}', [AdminController::class, 'deleteApplication'])->name('applications.delete');
        Route::post('/applications/{id}/restore', [AdminController::class, 'restoreApplication'])->name('applications.restore');
        Route::delete('/applications/{id}/force', [AdminController::class, 'forceDeleteApplication'])->name('applications.force');
        Route::get('/export/applications', [AdminController::class, 'exportApplications'])->name('export.applications');

        // AI Evaluations (C/R/U/D + Verify)
        Route::post('/ai-evaluations', [AdminController::class, 'storeEvaluation'])->name('evaluations.store');
        Route::put('/ai-evaluations/{evaluation}', [AdminController::class, 'updateEvaluation'])->name('evaluations.update');
        Route::delete('/ai-evaluations/{evaluation}', [AdminController::class, 'deleteEvaluation'])->name('evaluations.delete');
        Route::post('/ai-evaluations/{evaluation}/verify', [AdminController::class, 'verifyEvaluation'])->name('evaluations.verify');

        // AI Builders (C/R/U/D + Verify)
        Route::post('/ai-builders', [AdminController::class, 'storeBuilder'])->name('builders.store');
        Route::put('/ai-builders/{builder}', [AdminController::class, 'updateBuilder'])->name('builders.update');
        Route::delete('/ai-builders/{builder}', [AdminController::class, 'deleteBuilder'])->name('builders.delete');
        Route::post('/ai-builders/{builder}/verify', [AdminController::class, 'verifyBuilder'])->name('builders.verify');

        // Appi AI Chat Logs (C/R/U/D)
        Route::post('/chat-logs', [AdminController::class, 'storeChatLog'])->name('chats.store');
        Route::put('/chat-logs/{chatLog}', [AdminController::class, 'updateChatLog'])->name('chats.update');
        Route::delete('/chat-logs/{chatLog}', [AdminController::class, 'deleteChatLog'])->name('chats.delete');

        // Newsletter Subscribers (C/R/U/D)
        Route::post('/subscribers', [AdminController::class, 'storeSubscriber'])->name('subscribers.store');
        Route::put('/subscribers/{subscriber}', [AdminController::class, 'updateSubscriber'])->name('subscribers.update');
        Route::delete('/subscribers/{subscriber}', [AdminController::class, 'deleteSubscriber'])->name('subscribers.delete');

        // Kharchify Expense & Finance Tracker (C/R/U/D + Export)
        Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses');
        Route::get('/forecast', [FinanceForecastController::class, 'index'])->name('forecast');
        Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
        Route::put('/expenses/{expense}', [ExpenseController::class, 'update'])->name('expenses.update');
        Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.delete');
        Route::get('/export/expenses', [ExpenseController::class, 'export'])->name('export.expenses');

        // Digital Marketing Agency Management Suite (C/R/U/D across all 3 sub-sections)
        Route::get('/agency', [AgencyController::class, 'index'])->name('agency');
        Route::post('/agency/clients', [AgencyController::class, 'storeClient'])->name('agency.clients.store');
        Route::put('/agency/clients/{client}', [AgencyController::class, 'updateClient'])->name('agency.clients.update');
        Route::delete('/agency/clients/{client}', [AgencyController::class, 'deleteClient'])->name('agency.clients.delete');
        Route::post('/agency/campaigns', [AgencyController::class, 'storeCampaign'])->name('agency.campaigns.store');
        Route::put('/agency/campaigns/{campaign}', [AgencyController::class, 'updateCampaign'])->name('agency.campaigns.update');
        Route::delete('/agency/campaigns/{campaign}', [AgencyController::class, 'deleteCampaign'])->name('agency.campaigns.delete');
        Route::post('/agency/calendar', [AgencyController::class, 'storeCalendar'])->name('agency.calendar.store');
        Route::put('/agency/calendar/{item}', [AgencyController::class, 'updateCalendar'])->name('agency.calendar.update');
        Route::patch('/agency/calendar/{item}/status', [AgencyController::class, 'updateCalendarStatus'])->name('agency.calendar.status');
        Route::delete('/agency/calendar/{item}', [AgencyController::class, 'deleteCalendar'])->name('agency.calendar.delete');

        // Blogs CMS (C/R/U/D)
        Route::get('/blogs', [AdminController::class, 'blogs'])->name('blogs');
        Route::post('/blogs', [AdminController::class, 'storeBlog'])->name('blogs.store');
        Route::put('/blogs/{blog}', [AdminController::class, 'updateBlog'])->name('blogs.update');
        Route::patch('/blogs/{blog}/toggle', [AdminController::class, 'toggleBlogStatus'])->name('blogs.toggle');
        Route::delete('/blogs/{blog}', [AdminController::class, 'deleteBlog'])->name('blogs.delete');

        // Dynamic Job Openings Manager (C/R/U/D)
        Route::get('/jobs', [AdminController::class, 'jobs'])->name('jobs');
        Route::post('/jobs', [AdminController::class, 'storeJob'])->name('jobs.store');
        Route::put('/jobs/{job}', [AdminController::class, 'updateJob'])->name('jobs.update');
        Route::patch('/jobs/{job}/toggle', [AdminController::class, 'toggleJob'])->name('jobs.toggle');
        Route::delete('/jobs/{job}', [AdminController::class, 'deleteJob'])->name('jobs.delete');

        // Instagram Gallery Manager (C/R/U/D)
        Route::get('/instagram', [AdminController::class, 'instagram'])->name('instagram');
        Route::post('/instagram', [AdminController::class, 'storeInstagram'])->name('instagram.store');
        Route::put('/instagram/{post}', [AdminController::class, 'updateInstagram'])->name('instagram.update');
        Route::patch('/instagram/{post}/toggle', [AdminController::class, 'toggleInstagram'])->name('instagram.toggle');
        Route::delete('/instagram/{post}', [AdminController::class, 'deleteInstagram'])->name('instagram.delete');

        // Site Settings, Team RBAC (C/R/U/D) & Audit Logs (R/D)
        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
        Route::post('/settings', [AdminController::class, 'saveSettings'])->name('settings.save');
        Route::post('/settings/password', [AdminController::class, 'changePassword'])->name('settings.password');
        Route::get('/team', [AdminController::class, 'team'])->name('team');
        Route::post('/team', [AdminController::class, 'storeTeamUser'])->name('team.store');
        Route::put('/team/{user}', [AdminController::class, 'updateTeamUser'])->name('team.update');
        Route::patch('/team/{user}/toggle', [AdminController::class, 'toggleTeamUser'])->name('team.toggle');
        Route::delete('/team/{user}', [AdminController::class, 'deleteTeamUser'])->name('team.delete');
        Route::get('/audit-logs', [AdminController::class, 'auditLogs'])->name('audit-logs');
        Route::delete('/audit-logs/{log}', [AdminController::class, 'deleteAuditLog'])->name('audit-logs.delete');
        Route::delete('/audit-logs', [AdminController::class, 'clearAuditLogs'])->name('audit-logs.clear');
    });
});
