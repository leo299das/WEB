<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Expense;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExpenseController extends Controller
{
    public function index(Request $request): View
    {
        $type = $request->query('type', 'all');
        $office = $request->query('office', 'all');
        $category = $request->query('category', 'all');

        $query = Expense::query();
        if (in_array($type, ['expense', 'income'])) $query->where('type', $type);
        if ($office !== 'all') $query->where('office', $office);
        if ($category !== 'all') $query->where('category', $category);

        $transactions = $query->orderByDesc('txn_date')->orderByDesc('id')->get();

        $totalIncome = (float) Expense::where('type', 'income')->sum('amount');
        $totalExpense = (float) Expense::where('type', 'expense')->sum('amount');
        $netBalance = $totalIncome - $totalExpense;
        $monthlyBudget = (float) (SiteSetting::getVal('monthly_expense_budget', '350000') ?: 350000);
        $budgetPct = $monthlyBudget > 0 ? min(100, round(($totalExpense / $monthlyBudget) * 100, 1)) : 0;

        $categoryTotals = Expense::where('type', 'expense')
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->pluck('total', 'category');

        $officeTotals = Expense::where('type', 'expense')
            ->selectRaw('office, SUM(amount) as total')
            ->groupBy('office')
            ->pluck('total', 'office');

        $categories = Expense::select('category')->distinct()->pluck('category');

        return view('admin.expenses', compact(
            'transactions', 'type', 'office', 'category', 'categories',
            'totalIncome', 'totalExpense', 'netBalance', 'monthlyBudget',
            'budgetPct', 'categoryTotals', 'officeTotals'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:expense,income'],
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:80'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'gst_rate' => ['nullable', 'numeric', 'in:0,5,12,18,28'],
            'gst_type' => ['nullable', 'in:intra,inter,exempt'],
            'is_itc_eligible' => ['nullable', 'boolean'],
            'sac_hsn' => ['nullable', 'string', 'max:20'],
            'payment_method' => ['required', 'string', 'max:40'],
            'office' => ['required', 'string', 'max:40'],
            'vendor' => ['nullable', 'string', 'max:140'],
            'reference_no' => ['nullable', 'string', 'max:80'],
            'txn_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $gstRate = (float) ($validated['gst_rate'] ?? 18);
        $gstType = $validated['gst_type'] ?? 'intra';
        $gstAmt = ($gstType !== 'exempt' && $gstRate > 0)
            ? round(((float) $validated['amount'] * $gstRate) / (100 + $gstRate), 2)
            : 0;

        $entry = Expense::create([
            ...$validated,
            'gst_rate' => $gstRate,
            'gst_type' => $gstType,
            'gst_amount' => $gstAmt,
            'is_itc_eligible' => $request->has('is_itc_eligible') ? $request->boolean('is_itc_eligible') : ($validated['type'] === 'expense' && $gstRate > 0),
            'sac_hsn' => $validated['sac_hsn'] ?: '998314',
            'recorded_by' => Auth::user()?->name ?? 'Admin',
        ]);

        AuditLog::record('finance.' . $entry->type, 'Expense', $entry->id, "{$entry->title} — ₹{$entry->amount}");
        return back()->with('success', ucfirst($entry->type) . " entry saved: ₹" . number_format((float) $entry->amount, 2));
    }

    public function update(Request $request, Expense $expense): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:expense,income'],
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:80'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'gst_rate' => ['nullable', 'numeric', 'in:0,5,12,18,28'],
            'gst_type' => ['nullable', 'in:intra,inter,exempt'],
            'is_itc_eligible' => ['nullable', 'boolean'],
            'sac_hsn' => ['nullable', 'string', 'max:20'],
            'payment_method' => ['required', 'string', 'max:40'],
            'office' => ['required', 'string', 'max:40'],
            'vendor' => ['nullable', 'string', 'max:140'],
            'reference_no' => ['nullable', 'string', 'max:80'],
            'txn_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $gstRate = (float) ($validated['gst_rate'] ?? $expense->gst_rate ?? 18);
        $gstType = $validated['gst_type'] ?? $expense->gst_type ?? 'intra';
        $gstAmt = ($gstType !== 'exempt' && $gstRate > 0)
            ? round(((float) $validated['amount'] * $gstRate) / (100 + $gstRate), 2)
            : 0;

        $expense->update([
            ...$validated,
            'gst_rate' => $gstRate,
            'gst_type' => $gstType,
            'gst_amount' => $gstAmt,
            'is_itc_eligible' => $request->has('is_itc_eligible') ? $request->boolean('is_itc_eligible') : $expense->is_itc_eligible,
        ]);
        AuditLog::record('finance.updated', 'Expense', $expense->id, "{$expense->title} — ₹{$expense->amount}");
        return back()->with('success', "Transaction '{$expense->title}' updated.");
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        AuditLog::record('finance.deleted', 'Expense', $expense->id, "{$expense->title} — ₹{$expense->amount}");
        $expense->delete();
        return back()->with('success', 'Transaction deleted.');
    }

    public function export(): StreamedResponse
    {
        AuditLog::record('export.expenses', 'Expense', null, 'Exported Daxfyn ledger CSV');
        $rows = Expense::orderByDesc('txn_date')->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Type', 'Date', 'Title', 'Category', 'Amount (INR)', 'Payment', 'Office', 'Vendor', 'Reference', 'Recorded By', 'Notes']);
            foreach ($rows as $r) {
                fputcsv($out, [
                    $r->id, $r->type, $r->txn_date?->toDateString(), $r->title,
                    $r->category, $r->amount, $r->payment_method, $r->office,
                    $r->vendor, $r->reference_no, $r->recorded_by, $r->notes,
                ]);
            }
            fclose($out);
        }, 'daxton-daxfyn-ledger-' . date('Y-m-d') . '.csv', ['Content-Type' => 'text/csv']);
    }
}
