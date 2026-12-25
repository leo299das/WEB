@extends('admin.layout')

@section('title', 'Profit/Loss, Indian GST & Future Prediction — Daxton ITSS')

@section('content')
<div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-6 border-b border-ink/15">
    <div>
        <span class="font-mono-tech text-[10px] uppercase text-crimson font-semibold block mb-1">India Rules · GSTIN 27AAICD6057B1ZS · Maharashtra (Code 27)</span>
        <h1 class="font-display text-3xl sm:text-4xl font-bold tracking-tight">Profit/Loss, GST &amp; Future Prediction</h1>
    </div>
    <a href="{{ route('admin.expenses') }}" class="rounded-full bg-ink text-paper px-5 py-2 font-mono-tech text-[10px] uppercase font-semibold hover:bg-crimson transition">₹ Manage Daxfyn Entries</a>
</div>

{{-- ===================================================================== --}}
{{-- LIVE P&L + CORPORATE TAX SNAPSHOT (EX-GST ACCOUNTING)                 --}}
{{-- ===================================================================== --}}
<div class="grid grid-cols-2 lg:grid-cols-5 gap-3 sm:gap-4 mt-6">
    <div class="bg-white border border-ink/15 p-5">
        <div class="font-mono-tech text-[9px] uppercase text-muted">Revenue (Ex-GST)</div>
        <div class="mt-2 font-display text-2xl sm:text-3xl font-bold tabular-nums text-emerald-700">₹{{ number_format($revenueExGst) }}</div>
        <div class="text-[10px] text-muted mt-1">Gross: ₹{{ number_format($grossIncome) }}</div>
    </div>
    <div class="bg-white border border-ink/15 p-5">
        <div class="font-mono-tech text-[9px] uppercase text-muted">Expenses (Ex-ITC)</div>
        <div class="mt-2 font-display text-2xl sm:text-3xl font-bold tabular-nums text-crimson">₹{{ number_format($expenseExGst) }}</div>
        <div class="text-[10px] text-muted mt-1">Gross: ₹{{ number_format($grossExpense) }}</div>
    </div>
    <div class="bg-ink text-paper p-5">
        <div class="font-mono-tech text-[9px] uppercase {{ $profitBeforeTax >= 0 ? 'text-emerald-400' : 'text-crimson' }}">
            {{ $profitBeforeTax >= 0 ? 'Operating Profit' : 'Operating Loss' }}
        </div>
        <div class="mt-2 font-display text-2xl sm:text-3xl font-bold tabular-nums">
            {{ $profitBeforeTax < 0 ? '−' : '' }}₹{{ number_format(abs($profitBeforeTax)) }}
        </div>
        <div class="text-[10px] text-white/60 mt-1">Margin: {{ $profitMarginPct }}%</div>
    </div>
    <div class="bg-white border border-ink/15 p-5">
        <div class="font-mono-tech text-[9px] uppercase text-muted">Est. Income Tax (115BAA)</div>
        <div class="mt-2 font-display text-2xl sm:text-3xl font-bold tabular-nums">₹{{ number_format($estimatedCorpTax) }}</div>
        <div class="text-[10px] text-muted mt-1">25.17% effective Pvt. Ltd.</div>
    </div>
    <div class="border-2 {{ $netProfitAfterTax >= 0 ? 'border-emerald-600 bg-emerald-50/50' : 'border-crimson bg-red-50/60' }} p-5 col-span-2 lg:col-span-1">
        <div class="font-mono-tech text-[9px] uppercase font-semibold {{ $netProfitAfterTax >= 0 ? 'text-emerald-800' : 'text-crimson' }}">
            Net {{ $netProfitAfterTax >= 0 ? 'Profit' : 'Loss' }} After Tax
        </div>
        <div class="mt-2 font-display text-2xl sm:text-3xl font-bold tabular-nums {{ $netProfitAfterTax >= 0 ? 'text-emerald-800' : 'text-crimson' }}">
            {{ $netProfitAfterTax < 0 ? '−' : '' }}₹{{ number_format(abs($netProfitAfterTax)) }}
        </div>
        <div class="text-[10px] text-muted mt-1">{{ $profitBeforeTax < 0 ? 'Tax ₹0 · Loss carry-forward 8 yrs' : 'Keep aside for Advance Tax' }}</div>
    </div>
</div>

{{-- ===================================================================== --}}
{{-- INDIAN GST SUMMARY (CGST / SGST / IGST / ITC)                         --}}
{{-- ===================================================================== --}}
<div class="mt-7 grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-7 bg-white border border-ink/15 p-6 sm:p-7">
        <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-ink/10">
            <div>
                <span class="font-mono-tech text-[10px] uppercase text-crimson font-semibold">GST Ledger · India (SAC 998314 / 998361)</span>
                <h2 class="font-display text-2xl font-bold">Monthly GST &amp; Input Tax Credit (ITC)</h2>
            </div>
            <span class="rounded-full px-3 py-1 font-mono-tech text-[10px] uppercase font-semibold {{ $gstPayable > 0 ? 'bg-crimson text-white' : 'bg-emerald-100 text-emerald-800' }}">
                {{ $gstPayable > 0 ? 'Payable: ₹' . number_format($gstPayable) : 'ITC Credit: ₹' . number_format($itcCarryForward) }}
            </span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 py-5 border-b border-ink/10 text-xs">
            <div>
                <div class="font-mono-tech text-[9px] uppercase text-muted">Output CGST (9%)</div>
                <div class="mt-1 font-display text-xl font-bold">₹{{ number_format($outputCgst) }}</div>
            </div>
            <div>
                <div class="font-mono-tech text-[9px] uppercase text-muted">Output SGST (9%)</div>
                <div class="mt-1 font-display text-xl font-bold">₹{{ number_format($outputSgst) }}</div>
            </div>
            <div>
                <div class="font-mono-tech text-[9px] uppercase text-muted">Output IGST (18%)</div>
                <div class="mt-1 font-display text-xl font-bold">₹{{ number_format($outputIgst) }}</div>
            </div>
            <div>
                <div class="font-mono-tech text-[9px] uppercase text-emerald-700">Eligible ITC</div>
                <div class="mt-1 font-display text-xl font-bold text-emerald-700">−₹{{ number_format($eligibleItc) }}</div>
            </div>
        </div>

        <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div class="bg-paper border border-ink/10 p-4">
                <div class="font-mono-tech text-[9px] uppercase text-muted mb-1">Break-Even Target / Month</div>
                <div class="font-display text-2xl font-bold">₹{{ number_format($breakEvenRevenue) }}</div>
                <p class="text-[11px] text-muted mt-1">Minimum gross billing (incl. 18% GST) needed to avoid a monthly loss.</p>
            </div>
            <div class="bg-paper border border-ink/10 p-4">
                <div class="font-mono-tech text-[9px] uppercase text-muted mb-1">Recurring MRR + Weighted Pipeline</div>
                <div class="font-display text-2xl font-bold">₹{{ number_format($recurringMrr) }} <span class="text-xs font-normal text-muted">/ mo MRR</span></div>
                <p class="text-[11px] text-muted mt-1">Plus ₹{{ number_format($weightedPipeline) }} probability-weighted sales pipeline.</p>
            </div>
        </div>
    </div>

    {{-- Interactive Indian GST Invoice & TDS Calculator --}}
    <div class="lg:col-span-5 bg-ink text-paper p-6 sm:p-7">
        <span class="font-mono-tech text-[10px] uppercase text-crimson font-semibold">Instant India Tax Tool</span>
        <h2 class="font-display text-2xl font-bold mt-1">GST Invoice &amp; TDS Calculator</h2>

        <div class="mt-5 space-y-3 text-xs">
            <div>
                <label class="block font-mono-tech text-[10px] uppercase text-white/55 mb-1">Invoice Base Amount (₹)</label>
                <input id="calc-base" type="number" value="100000" min="0" class="w-full bg-graphite border border-white/25 px-3.5 py-2.5 text-sm text-white focus:border-crimson focus:outline-none">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-mono-tech text-[10px] uppercase text-white/55 mb-1">Client Location</label>
                    <select id="calc-place" class="w-full bg-graphite border border-white/25 px-3 py-2 text-xs text-white">
                        <option value="intra">Maharashtra (CGST+SGST)</option>
                        <option value="inter">Other State (IGST)</option>
                        <option value="export">Export (0% LUT)</option>
                    </select>
                </div>
                <div>
                    <label class="block font-mono-tech text-[10px] uppercase text-white/55 mb-1">TDS Section</label>
                    <select id="calc-tds" class="w-full bg-graphite border border-white/25 px-3 py-2 text-xs text-white">
                        <option value="0">No TDS (0%)</option>
                        <option value="2">194J Tech / 194C Co. (2%)</option>
                        <option value="10">194J Prof. / 194I Rent (10%)</option>
                        <option value="1">194C Individual (1%)</option>
                    </select>
                </div>
            </div>

            <div class="mt-4 pt-4 border-t border-white/15 space-y-2 font-mono-tech text-[11px]">
                <div class="flex justify-between"><span id="calc-gst-label" class="text-white/60">CGST (9%) + SGST (9%)</span><span id="calc-gst-amt" class="text-white font-semibold">₹18,000</span></div>
                <div class="flex justify-between"><span class="text-white/60">Gross Invoice Total</span><span id="calc-gross" class="text-white font-bold">₹1,18,000</span></div>
                <div class="flex justify-between"><span class="text-white/60">Client TDS Deducted</span><span id="calc-tds-amt" class="text-crimson">−₹0</span></div>
                <div class="flex justify-between pt-2 border-t border-white/15 text-sm"><span class="text-emerald-400 font-semibold">Net Bank Credit</span><span id="calc-net" class="text-emerald-400 font-bold">₹1,18,000</span></div>
            </div>
        </div>
    </div>
</div>

{{-- ===================================================================== --}}
{{-- FUTURE PREDICTION & LOSS RISK ENGINE (6-MONTH INTERACTIVE FORECAST)   --}}
{{-- ===================================================================== --}}
<div class="mt-7 bg-white border border-ink/15 p-6 sm:p-8">
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 pb-5 border-b border-ink/10">
        <div>
            <span class="font-mono-tech text-[10px] uppercase text-crimson font-semibold">Predictive Modeling · What-If Simulator</span>
            <h2 class="font-display text-2xl sm:text-3xl font-bold mt-1">6-Month Profit &amp; Loss Forecast</h2>
        </div>
        <div class="flex flex-wrap gap-2">
            <button type="button" onclick="applyScenario('best')" class="rounded-full border border-emerald-600 text-emerald-700 px-3.5 py-1.5 font-mono-tech text-[10px] uppercase font-semibold hover:bg-emerald-600 hover:text-white transition cursor-pointer">Best Case (+20%)</button>
            <button type="button" onclick="applyScenario('base')" class="rounded-full bg-ink text-paper px-3.5 py-1.5 font-mono-tech text-[10px] uppercase font-semibold cursor-pointer">Realistic Base</button>
            <button type="button" onclick="applyScenario('worst')" class="rounded-full border border-crimson text-crimson px-3.5 py-1.5 font-mono-tech text-[10px] uppercase font-semibold hover:bg-crimson hover:text-white transition cursor-pointer">Loss Stress (-25%)</button>
        </div>
    </div>

    {{-- Live Loss Risk Alert Banner --}}
    <div id="fc-alert" class="mt-5 px-5 py-3.5 text-xs font-medium border-l-4"></div>

    <div class="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-4 space-y-5">
            <div>
                <div class="flex justify-between font-mono-tech text-[10px] uppercase mb-2">
                    <span class="text-muted">Monthly Growth %</span>
                    <span id="fc-growth-val" class="font-bold text-ink">+6%</span>
                </div>
                <input id="fc-growth" type="range" min="-25" max="30" step="1" value="6" class="w-full accent-crimson">
            </div>
            <div>
                <div class="flex justify-between font-mono-tech text-[10px] uppercase mb-2">
                    <span class="text-muted">Extra Monthly Cost / Hiring (₹)</span>
                    <span id="fc-extra-val" class="font-bold text-ink">₹0</span>
                </div>
                <input id="fc-extra" type="range" min="0" max="250000" step="10000" value="0" class="w-full accent-crimson">
            </div>
            <div>
                <div class="flex justify-between font-mono-tech text-[10px] uppercase mb-2">
                    <span class="text-muted">Revenue Shock / Churn %</span>
                    <span id="fc-churn-val" class="font-bold text-ink">0%</span>
                </div>
                <input id="fc-churn" type="range" min="0" max="50" step="5" value="0" class="w-full accent-crimson">
            </div>

            <div class="border-t border-ink/10 pt-4 space-y-2 text-xs">
                <div class="flex justify-between"><span class="text-muted">Projected 6-Mo Revenue</span><span id="fc-tot-inc" class="font-mono-tech font-bold">—</span></div>
                <div class="flex justify-between"><span class="text-muted">Projected 6-Mo Expenses</span><span id="fc-tot-exp" class="font-mono-tech font-bold">—</span></div>
                <div class="flex justify-between text-sm pt-2 border-t border-ink/10"><span class="font-bold">Projected 6-Mo Net</span><span id="fc-tot-net" class="font-display text-xl font-bold">—</span></div>
                <div class="flex justify-between"><span class="text-muted">Est. Corporate Tax (25.17%)</span><span id="fc-tot-tax" class="font-mono-tech font-semibold">—</span></div>
            </div>
        </div>

        <div class="lg:col-span-8">
            <canvas id="forecastChart" height="145"></canvas>
        </div>
    </div>
</div>

{{-- ===================================================================== --}}
{{-- INDIAN GOVERNMENT COMPLIANCE CALENDAR                                 --}}
{{-- ===================================================================== --}}
<div class="mt-7 bg-white border border-ink/15 p-6 sm:p-7">
    <div class="flex flex-wrap items-end justify-between gap-3 pb-4 border-b border-ink/10">
        <div>
            <span class="font-mono-tech text-[10px] uppercase text-crimson font-semibold">Statutory Checklist · India Pvt. Ltd.</span>
            <h2 class="font-display text-2xl font-bold">Upcoming Government Deadlines</h2>
        </div>
        <span class="font-mono-tech text-[9px] uppercase text-muted">Indicative guidance — confirm final filings with your CA</span>
    </div>

    <div class="mt-5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($compliance as $item)
            <div class="border border-ink/15 bg-paper p-4">
                <div class="flex items-center justify-between font-mono-tech text-[9px] uppercase">
                    <span class="bg-ink text-paper px-2 py-0.5 font-semibold">{{ $item['code'] }}</span>
                    <span class="text-crimson font-semibold">{{ $item['due'] }}</span>
                </div>
                <h3 class="mt-2.5 text-sm font-bold leading-snug">{{ $item['title'] }}</h3>
                <p class="mt-1 text-[11px] text-muted">{{ $item['note'] }}</p>
            </div>
        @endforeach
    </div>
</div>
@endsection

@push('scripts')
<script>
const inr = (n) => (n < 0 ? '−₹' : '₹') + Math.round(Math.abs(n)).toLocaleString('en-IN');

// --- Instant Indian GST & TDS Calculator ---
function updateGstCalc() {
    const base = parseFloat(document.getElementById('calc-base').value || '0');
    const place = document.getElementById('calc-place').value;
    const tdsRate = parseFloat(document.getElementById('calc-tds').value || '0');

    const gstAmt = place === 'export' ? 0 : base * 0.18;
    const gstLabel = place === 'export' ? 'Export LUT (0% GST)' : (place === 'intra' ? 'CGST (9%) + SGST (9%)' : 'IGST (18%)');
    const gross = base + gstAmt;
    const tdsAmt = base * (tdsRate / 100);
    const net = gross - tdsAmt;

    document.getElementById('calc-gst-label').textContent = gstLabel;
    document.getElementById('calc-gst-amt').textContent = inr(gstAmt);
    document.getElementById('calc-gross').textContent = inr(gross);
    document.getElementById('calc-tds-amt').textContent = '−' + inr(tdsAmt);
    document.getElementById('calc-net').textContent = inr(net);
}
['calc-base', 'calc-place', 'calc-tds'].forEach(id => document.getElementById(id).addEventListener('input', updateGstCalc));
updateGstCalc();

// --- Interactive 6-Month Profit/Loss Predictor ---
const baseInc = {{ (float) $baseMonthlyIncome }};
const baseExp = {{ (float) $baseMonthlyExpense }};
const labels = @json($months);

const fcCtx = document.getElementById('forecastChart');
const fcChart = new Chart(fcCtx, {
    type: 'bar',
    data: {
        labels,
        datasets: [
            { label: 'Projected Revenue', data: [], backgroundColor: '#0a0a0b' },
            { label: 'Projected Expenses', data: [], backgroundColor: '#9ca3af' },
            { label: 'Net Profit / Loss', data: [], type: 'line', borderColor: '#d90416', backgroundColor: '#d90416', tension: 0.35, borderWidth: 3 }
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom', labels: { font: { size: 11 } } } },
        scales: { y: { ticks: { callback: v => '₹' + Math.round(v / 1000) + 'K' } } }
    }
});

function runForecast() {
    const g = parseFloat(document.getElementById('fc-growth').value) / 100;
    const extra = parseFloat(document.getElementById('fc-extra').value);
    const churn = parseFloat(document.getElementById('fc-churn').value) / 100;

    document.getElementById('fc-growth-val').textContent = (g >= 0 ? '+' : '') + Math.round(g * 100) + '%';
    document.getElementById('fc-extra-val').textContent = inr(extra);
    document.getElementById('fc-churn-val').textContent = Math.round(churn * 100) + '%';

    const incArr = [], expArr = [], netArr = [];
    let totInc = 0, totExp = 0, lossMonths = 0, firstLoss = null;
    for (let i = 0; i < 6; i++) {
        const inc = Math.max(0, Math.round(baseInc * (1 - churn) * Math.pow(1 + g, i)));
        const exp = Math.round((baseExp + extra) * Math.pow(1.02, i));
        const net = inc - exp;
        incArr.push(inc); expArr.push(exp); netArr.push(net);
        totInc += inc; totExp += exp;
        if (net < 0) { lossMonths++; if (!firstLoss) firstLoss = labels[i]; }
    }
    const totNet = totInc - totExp;
    const estTax = totNet > 0 ? totNet * 0.25168 : 0;

    document.getElementById('fc-tot-inc').textContent = inr(totInc);
    document.getElementById('fc-tot-exp').textContent = inr(totExp);
    const netEl = document.getElementById('fc-tot-net');
    netEl.textContent = inr(totNet);
    netEl.className = 'font-display text-xl font-bold ' + (totNet >= 0 ? 'text-emerald-700' : 'text-crimson');
    document.getElementById('fc-tot-tax').textContent = inr(estTax);

    const alertEl = document.getElementById('fc-alert');
    if (lossMonths > 0) {
        alertEl.className = 'mt-5 px-5 py-3.5 text-xs font-medium border-l-4 border-crimson bg-red-50 text-ink';
        alertEl.innerHTML = `<strong>LOSS RISK DETECTED:</strong> Projected shortfall in <strong>${lossMonths} of next 6 months</strong> (first in <strong>${firstLoss}</strong>). Reduce spend or close at least ${inr((baseExp + extra) * 1.18)} gross billing/month (incl. 18% GST) to break even.`;
    } else {
        alertEl.className = 'mt-5 px-5 py-3.5 text-xs font-medium border-l-4 border-emerald-600 bg-emerald-50 text-ink';
        alertEl.innerHTML = `<strong>HEALTHY PROFIT TRAJECTORY:</strong> All 6 projected months stay profitable. Reserve <strong>${inr(estTax)}</strong> for Corporate Income Tax (Sec 115BAA · 25.17%) across quarterly Advance Tax dates.`;
    }

    fcChart.data.datasets[0].data = incArr;
    fcChart.data.datasets[1].data = expArr;
    fcChart.data.datasets[2].data = netArr;
    fcChart.update();
}

function applyScenario(type) {
    if (type === 'best') { document.getElementById('fc-growth').value = 15; document.getElementById('fc-extra').value = 0; document.getElementById('fc-churn').value = 0; }
    if (type === 'base') { document.getElementById('fc-growth').value = 6; document.getElementById('fc-extra').value = 0; document.getElementById('fc-churn').value = 0; }
    if (type === 'worst') { document.getElementById('fc-growth').value = -5; document.getElementById('fc-extra').value = 40000; document.getElementById('fc-churn').value = 25; }
    runForecast();
}

['fc-growth', 'fc-extra', 'fc-churn'].forEach(id => document.getElementById(id).addEventListener('input', runForecast));
runForecast();
</script>
@endpush
