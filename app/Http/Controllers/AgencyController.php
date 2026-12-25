<?php

namespace App\Http\Controllers;

use App\Models\AgencyCampaign;
use App\Models\AgencyClient;
use App\Models\AuditLog;
use App\Models\ContentCalendarItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AgencyController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->query('tab', 'clients');
        $clients = AgencyClient::withCount(['campaigns', 'calendarItems'])->latest()->get();
        $campaigns = AgencyCampaign::with('client')->latest()->get();
        $calendar = ContentCalendarItem::with('client')->orderBy('publish_date')->get();

        $stats = [
            'clients_active' => $clients->where('status', 'active')->count(),
            'mrr' => (float) $clients->where('status', 'active')->sum('monthly_retainer'),
            'ad_spent' => (float) $campaigns->sum('spent'),
            'ad_budget' => (float) $campaigns->sum('budget'),
            'total_leads' => (int) $campaigns->sum('leads_generated'),
            'avg_cpl' => $campaigns->sum('leads_generated') > 0
                ? round((float) $campaigns->sum('spent') / (int) $campaigns->sum('leads_generated'), 2)
                : 0,
            'scheduled_posts' => $calendar->whereIn('status', ['design', 'review', 'scheduled'])->count(),
        ];

        return view('admin.agency', compact('tab', 'clients', 'campaigns', 'calendar', 'stats'));
    }

    public function storeClient(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'industry' => ['nullable', 'string', 'max:100'],
            'contact_name' => ['nullable', 'string', 'max:100'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'instagram_handle' => ['nullable', 'string', 'max:80'],
            'website_url' => ['nullable', 'string', 'max:255'],
            'monthly_retainer' => ['required', 'numeric', 'min:0'],
            'services_scope' => ['nullable', 'string', 'max:255'],
            'account_manager' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:onboarding,active,paused,completed'],
            'renewal_date' => ['nullable', 'date'],
        ]);
        $c = AgencyClient::create($validated);
        AuditLog::record('agency.client_created', 'AgencyClient', $c->id, "{$c->name} — ₹{$c->monthly_retainer}/mo");
        return back()->with('success', "Agency client '{$c->name}' added.");
    }

    public function updateClient(Request $request, AgencyClient $client): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'industry' => ['nullable', 'string', 'max:100'],
            'contact_name' => ['nullable', 'string', 'max:100'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'instagram_handle' => ['nullable', 'string', 'max:80'],
            'monthly_retainer' => ['required', 'numeric', 'min:0'],
            'services_scope' => ['nullable', 'string', 'max:255'],
            'account_manager' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:onboarding,active,paused,completed'],
            'renewal_date' => ['nullable', 'date'],
        ]);
        $client->update($validated);
        AuditLog::record('agency.client_updated', 'AgencyClient', $client->id, $client->name);
        return back()->with('success', "Client '{$client->name}' updated.");
    }

    public function deleteClient(AgencyClient $client): RedirectResponse
    {
        AuditLog::record('agency.client_deleted', 'AgencyClient', $client->id, $client->name);
        $client->delete();
        return back()->with('success', 'Agency client removed.');
    }

    public function storeCampaign(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'agency_client_id' => ['required', 'exists:agency_clients,id'],
            'name' => ['required', 'string', 'max:160'],
            'platform' => ['required', 'string', 'max:60'],
            'budget' => ['required', 'numeric', 'min:0'],
            'spent' => ['nullable', 'numeric', 'min:0'],
            'impressions' => ['nullable', 'integer', 'min:0'],
            'clicks' => ['nullable', 'integer', 'min:0'],
            'leads_generated' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', 'in:planning,live,paused,completed'],
        ]);
        $camp = AgencyCampaign::create($validated);
        AuditLog::record('agency.campaign_created', 'AgencyCampaign', $camp->id, $camp->name);
        return back()->with('success', "Campaign '{$camp->name}' launched in tracker.");
    }

    public function updateCampaign(Request $request, AgencyCampaign $campaign): RedirectResponse
    {
        $validated = $request->validate([
            'agency_client_id' => ['required', 'exists:agency_clients,id'],
            'name' => ['required', 'string', 'max:160'],
            'platform' => ['required', 'string', 'max:60'],
            'budget' => ['required', 'numeric', 'min:0'],
            'spent' => ['nullable', 'numeric', 'min:0'],
            'impressions' => ['nullable', 'integer', 'min:0'],
            'clicks' => ['nullable', 'integer', 'min:0'],
            'leads_generated' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', 'in:planning,live,paused,completed'],
        ]);
        $campaign->update($validated);
        AuditLog::record('agency.campaign_updated', 'AgencyCampaign', $campaign->id, $campaign->name);
        return back()->with('success', "Campaign '{$campaign->name}' updated.");
    }

    public function deleteCampaign(AgencyCampaign $campaign): RedirectResponse
    {
        $campaign->delete();
        return back()->with('success', 'Campaign removed.');
    }

    public function storeCalendar(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'agency_client_id' => ['nullable', 'exists:agency_clients,id'],
            'title' => ['required', 'string', 'max:180'],
            'platform' => ['required', 'string', 'max:60'],
            'content_type' => ['required', 'string', 'max:40'],
            'publish_date' => ['required', 'date'],
            'status' => ['required', 'in:idea,design,review,scheduled,posted'],
            'owner' => ['nullable', 'string', 'max:80'],
            'caption_notes' => ['nullable', 'string', 'max:1000'],
        ]);
        ContentCalendarItem::create($validated);
        AuditLog::record('agency.content_added', 'ContentCalendarItem', null, $validated['title']);
        return back()->with('success', 'Content deliverable added to calendar.');
    }

    public function updateCalendar(Request $request, ContentCalendarItem $item): RedirectResponse
    {
        $validated = $request->validate([
            'agency_client_id' => ['nullable', 'exists:agency_clients,id'],
            'title' => ['required', 'string', 'max:180'],
            'platform' => ['required', 'string', 'max:60'],
            'content_type' => ['required', 'string', 'max:40'],
            'publish_date' => ['required', 'date'],
            'status' => ['required', 'in:idea,design,review,scheduled,posted'],
            'owner' => ['nullable', 'string', 'max:80'],
            'caption_notes' => ['nullable', 'string', 'max:1000'],
        ]);
        $item->update($validated);
        AuditLog::record('agency.content_updated', 'ContentCalendarItem', $item->id, $item->title);
        return back()->with('success', "Deliverable '{$item->title}' updated.");
    }

    public function updateCalendarStatus(Request $request, ContentCalendarItem $item): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:idea,design,review,scheduled,posted'],
        ]);
        $item->update($validated);
        return back()->with('success', "'{$item->title}' moved to " . strtoupper($validated['status']) . '.');
    }

    public function deleteCalendar(ContentCalendarItem $item): RedirectResponse
    {
        $item->delete();
        return back()->with('success', 'Calendar item removed.');
    }
}
