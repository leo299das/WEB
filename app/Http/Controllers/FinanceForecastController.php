<?php

namespace App\Http\Controllers;

use App\Models\AgencyClient;
use App\Models\Expense;
use App\Models\Inquiry;
use Illuminate\View\View;

class FinanceForecastController extends Controller
{
    public function index(): View
    {
        $incomeRows = Expense::where('type', 'income')->get();
        $expenseRows = Expense::where('type', 'expense')->get();

        // Gross amounts recorded (GST-inclusive entries)
        $grossIncome = (float) $incomeRows->sum('amount');
        $grossExpense = (float) $expenseRows->sum('amount');

        // Output GST collected (on sales/income) & Input GST paid (eligible ITC on purchases/expenses)
        $outputGst = (float) $incomeRows->sum('gst_amount');
        $outputCgst = (float) $incomeRows->where('gst_type', 'intra')->sum('gst_amount') / 2;
        $outputSgst = $outputCgst;
        $outputIgst = (float) $incomeRows->where('gst_type', 'inter')->sum('gst_amount');

        $inputGstTotal = (float) $expenseRows->sum('gst_amount');
        $eligibleItc = (float) $expenseRows->where('is_itc_eligible', true)->sum('gst_amount');
        $nonEligibleGst = max(0, $inputGstTotal - $eligibleItc);

        // Net GST Payable = Output GST - Eligible Input Tax Credit (negative means ITC carry-forward credit!)
        $netGstDiff = round($outputGst - $eligibleItc, 2);
        $gstPayable = max(0, $netGstDiff);
        $itcCarryForward = $netGstDiff < 0 ? abs($netGstDiff) : 0;

        // Real P&L Ex-GST (Indian Accounting Basis)
        $revenueExGst = round($grossIncome - $outputGst, 2);
        $expenseExGst = round($grossExpense - $eligibleItc, 2);
        $profitBeforeTax = round($revenueExGst - $expenseExGst, 2);
        $profitMarginPct = $revenueExGst > 0 ? round(($profitBeforeTax / $revenueExGst) * 100, 1) : 0;

        // Indian Domestic Pvt. Ltd. Corporate Income Tax — Sec 115BAA
        // 22% base + 10% surcharge + 4% Health & Education Cess = 25.168% effective
        $corpTaxRate = 0.25168;
        $estimatedCorpTax = $profitBeforeTax > 0 ? round($profitBeforeTax * $corpTaxRate, 2) : 0;
        $netProfitAfterTax = round($profitBeforeTax - $estimatedCorpTax, 2);

        // Recurring & Pipeline Forecasting Inputs
        $recurringMrr = (float) AgencyClient::where('status', 'active')->sum('monthly_retainer');
        $weightedPipeline = (float) Inquiry::whereNotIn('status', ['closed'])->get()->sum(function ($inq) {
            $prob = match ($inq->status) {
                'won' => 1.0,
                'qualified' => 0.55,
                'contacted' => 0.25,
                'new' => 0.10,
                default => 0.0,
            };
            return ((float) $inq->estimated_value) * $prob;
        });

        // Baseline monthly run-rate (blend of actuals + recurring MRR)
        $baseMonthlyIncome = max($revenueExGst, $recurringMrr + ($weightedPipeline / 6));
        $baseMonthlyExpense = max($expenseExGst, 120000); // floor if sparse
        $breakEvenRevenue = round($baseMonthlyExpense * 1.18, 2); // gross revenue needed incl. 18% GST

        // 6-month baseline forecast (interactive sliders also override live in browser!)
        $months = [];
        $projIncome = [];
        $projExpense = [];
        $projNet = [];
        $cumCash = $netProfitAfterTax;
        $lossMonths = 0;

        for ($i = 1; $i <= 6; $i++) {
            $months[] = now()->addMonths($i)->format('M Y');
            $inc = round($baseMonthlyIncome * pow(1.06, $i - 1), 0);
            $exp = round($baseMonthlyExpense * pow(1.025, $i - 1), 0);
            $net = $inc - $exp;
            $cumCash += $net;
            if ($net < 0) $lossMonths++;
            $projIncome[] = $inc;
            $projExpense[] = $exp;
            $projNet[] = $net;
        }

        // Indian Govt Compliance Deadlines (dynamic next dates)
        $nextMonth = now()->addMonth();
        $compliance = [
            ['code' => 'TDS DEPOSIT', 'title' => 'Monthly TDS Payment (Sec 194C / 194J / 194I)', 'due' => $nextMonth->copy()->day(7)->format('d M Y'), 'note' => '2% IT/call-center tech, 10% prof/rent'],
            ['code' => 'GSTR-1', 'title' => 'Outward Supplies / Sales Invoices Return', 'due' => $nextMonth->copy()->day(11)->format('d M Y'), 'note' => 'Upload B2B GSTIN invoices & SAC codes'],
            ['code' => 'GSTR-3B', 'title' => 'Monthly Summary Return & GST Tax Payment', 'due' => $nextMonth->copy()->day(20)->format('d M Y'), 'note' => 'Claim ITC & pay net GST payable'],
            ['code' => 'ADVANCE TAX', 'title' => 'Quarterly Corporate Advance Tax (Pvt. Ltd.)', 'due' => '15 Jun / Sep / Dec / Mar', 'note' => 'Mandatory if annual tax > ₹10,000'],
            ['code' => 'PF / ESIC', 'title' => 'Employee EPF & ESIC Monthly Return', 'due' => $nextMonth->copy()->day(15)->format('d M Y'), 'note' => 'Applies when headcount crosses 20 / 10'],
            ['code' => 'MCA / ROC', 'title' => 'Annual Filing (AOC-4 & MGT-7A) + Audit', 'due' => 'Sep / Oct / Nov (Annual)', 'note' => 'CIN: U72900PN2021PTC202497'],
        ];

        return view('admin.forecast', compact(
            'grossIncome', 'grossExpense',
            'outputGst', 'outputCgst', 'outputSgst', 'outputIgst',
            'inputGstTotal', 'eligibleItc', 'nonEligibleGst',
            'gstPayable', 'itcCarryForward',
            'revenueExGst', 'expenseExGst',
            'profitBeforeTax', 'profitMarginPct',
            'estimatedCorpTax', 'netProfitAfterTax',
            'recurringMrr', 'weightedPipeline',
            'baseMonthlyIncome', 'baseMonthlyExpense', 'breakEvenRevenue',
            'months', 'projIncome', 'projExpense', 'projNet', 'lossMonths',
            'compliance'
        ));
    }
}
