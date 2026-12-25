@extends('admin.layout')

@section('title', 'Daxfyn Expense & Finance Tracker — Daxton ITSS')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-ink/15">
    <div>
        <span class="font-mono-tech text-[10px] uppercase text-crimson font-semibold block mb-1">Daxfyn · Internal Finance Ledger</span>
        <h1 class="font-display text-3xl sm:text-4xl font-bold tracking-tight">Expense &amp; Income Tracker</h1>
    </div>
    <a href="{{ route('admin.export.expenses') }}" class="rounded-full border border-ink/25 bg-white px-4 py-2 font-mono-tech text-[10px] uppercase font-semibold hover:border-ink transition">↓ Export Ledger CSV</a>
</div>

{{-- KPI Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-6">
    <div class="bg-ink text-paper p-5">
        <div class="font-mono-tech text-[9px] uppercase text-emerald-400">Total Income</div>
        <div class="mt-2 font-display text-3xl font-bold tabular-nums">₹{{ number_format($totalIncome) }}</div>
    </div>
    <div class="bg-white border border-ink/15 p-5">
        <div class="font-mono-tech text-[9px] uppercase text-crimson">Total Expenses</div>
        <div class="mt-2 font-display text-3xl font-bold tabular-nums text-crimson">₹{{ number_format($totalExpense) }}</div>
    </div>
    <div class="bg-white border border-ink/15 p-5">
        <div class="font-mono-tech text-[9px] uppercase text-muted">Net Balance</div>
        <div class="mt-2 font-display text-3xl font-bold tabular-nums {{ $netBalance >= 0 ? 'text-emerald-700' : 'text-crimson' }}">₹{{ number_format($netBalance) }}</div>
    </div>
    <div class="bg-white border border-ink/15 p-5">
        <div class="flex justify-between font-mono-tech text-[9px] uppercase text-muted">
            <span>Budget Used</span><span class="font-semibold text-ink">{{ $budgetPct }}%</span>
        </div>
        <div class="mt-3 h-2 w-full bg-stone overflow-hidden">
            <div class="h-full {{ $budgetPct > 85 ? 'bg-crimson' : 'bg-ink' }}" style="width: {{ $budgetPct }}%"></div>
        </div>
        <div class="mt-2 font-mono-tech text-[10px] text-muted">of ₹{{ number_format($monthlyBudget) }} monthly cap</div>
    </div>
</div>

{{-- Add Entry + Category Chart --}}
<div class="mt-7 grid grid-cols-1 lg:grid-cols-12 gap-6">
    <form action="{{ route('admin.expenses.store') }}" method="POST" class="lg:col-span-5 bg-white border border-ink/15 p-6 space-y-3.5">
        @csrf
        <h2 class="font-display text-xl font-bold">Record Transaction</h2>
        <div class="grid grid-cols-2 gap-3">
            <select name="type" class="border border-ink/25 bg-paper px-3 py-2 text-xs font-semibold">
                <option value="expense">Expense (Out)</option>
                <option value="income">Income (In)</option>
            </select>
            <input type="date" name="txn_date" value="{{ date('Y-m-d') }}" required class="border border-ink/25 bg-paper px-3 py-2 text-xs">
        </div>
        <input type="text" name="title" required placeholder="Description (e.g. Meta Ads Pool, Office Rent)" class="w-full border border-ink/25 bg-paper px-3 py-2.5 text-xs">
        <div class="grid grid-cols-2 gap-3">
            <input type="number" step="0.01" name="amount" required placeholder="Amount (₹)" class="border border-ink/25 bg-paper px-3 py-2 text-xs">
            <select name="category" class="border border-ink/25 bg-paper px-3 py-2 text-xs">
                @foreach(['Office Rent','Salaries','Cloud & Infra','Marketing Ads','Software Tools','Travel','Operations','SaaS Subscription','Agency Retainer','Project Billing','Other'] as $cat)
                    <option value="{{ $cat }}">{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <select name="payment_method" class="border border-ink/25 bg-paper px-3 py-2 text-xs">
                <option>UPI</option><option>Bank</option><option>Card</option><option>Cash</option>
            </select>
            <select name="office" class="border border-ink/25 bg-paper px-3 py-2 text-xs">
                <option>Pune</option><option>Satara</option><option>Shared</option><option>Remote</option>
            </select>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <select name="gst_rate" class="border border-ink/25 bg-paper px-3 py-2 text-xs">
                <option value="18">GST 18% (IT / Agency)</option>
                <option value="0">GST 0% / Exempt</option>
                <option value="5">GST 5%</option>
                <option value="12">GST 12%</option>
                <option value="28">GST 28%</option>
            </select>
            <select name="gst_type" class="border border-ink/25 bg-paper px-3 py-2 text-xs">
                <option value="intra">Intra-State (MH: CGST+SGST)</option>
                <option value="inter">Inter-State (IGST)</option>
                <option value="exempt">Exempt / Export LUT</option>
            </select>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <input type="text" name="vendor" placeholder="Vendor / Client" class="border border-ink/25 bg-paper px-3 py-2 text-xs">
            <input type="text" name="reference_no" placeholder="Invoice / UTR #" class="border border-ink/25 bg-paper px-3 py-2 text-xs">
        </div>
        <label class="flex items-center gap-2 text-[11px] text-muted"><input type="checkbox" name="is_itc_eligible" value="1" checked class="accent-crimson"> Eligible for GST Input Tax Credit (ITC)</label>
        <label class="flex items-center gap-2 text-[11px] text-muted"><input type="checkbox" name="is_itc_eligible" value="1" checked class="accent-crimson"> Eligible for GST Input Tax Credit (ITC)</label>
        <button type="submit" class="w-full rounded-full bg-crimson text-white py-3 font-mono-tech text-xs font-semibold uppercase hover:bg-ink transition cursor-pointer">Save to Daxfyn Ledger</button>
    </form>

    <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div class="bg-white border border-ink/15 p-6">
            <div class="font-mono-tech text-[10px] uppercase text-muted mb-3">Spend by Category</div>
            <canvas id="expCatChart" height="220"></canvas>
        </div>
        <div class="bg-white border border-ink/15 p-6">
            <div class="font-mono-tech text-[10px] uppercase text-muted mb-3">Spend by Office Hub</div>
            <canvas id="expOfficeChart" height="220"></canvas>
        </div>
    </div>
</div>

{{-- Ledger Table --}}
<div class="mt-7 bg-white border border-ink/15 overflow-x-auto">
    <table class="w-full text-left text-xs min-w-[820px]">
        <thead class="bg-stone border-b border-ink/15 font-mono-tech text-[10px] uppercase text-muted">
            <tr><th class="px-4 py-3">Date</th><th class="px-4 py-3">Description &amp; Vendor</th><th class="px-4 py-3">Category / Office</th><th class="px-4 py-3">Payment</th><th class="px-4 py-3 text-right">Amount (₹)</th><th class="px-4 py-3 text-right">Action</th></tr>
        </thead>
        <tbody class="divide-y divide-ink/10">
            @foreach($transactions as $txn)
                <tr>
                    <td class="px-4 py-3.5 font-mono-tech text-[10px] text-muted whitespace-nowrap">{{ $txn->txn_date?->format('M d, Y') }}</td>
                    <td class="px-4 py-3.5"><div class="font-semibold">{{ $txn->title }}</div><div class="text-[10px] text-muted">{{ $txn->vendor ?: '—' }} @if($txn->reference_no)· {{ $txn->reference_no }}@endif</div></td>
                    <td class="px-4 py-3.5"><span class="bg-stone px-2 py-0.5 font-mono-tech text-[9px] uppercase">{{ $txn->category }}</span> <span class="text-muted text-[10px] ml-1">{{ $txn->office }}</span></td>
                    <td class="px-4 py-3.5 font-mono-tech text-[10px]">{{ $txn->payment_method }}</td>
                    <td class="px-4 py-3.5 text-right font-display text-base font-bold tabular-nums {{ $txn->type === 'income' ? 'text-emerald-700' : 'text-crimson' }}">
                        {{ $txn->type === 'income' ? '+' : '−' }}₹{{ number_format((float)$txn->amount) }}
                        @if($txn->gst_amount > 0)
                            <div class="font-mono-tech text-[9px] font-normal text-muted">GST {{ (int)$txn->gst_rate }}%: ₹{{ number_format((float)$txn->gst_amount) }} ({{ strtoupper($txn->gst_type) }})</div>
                        @endif
                    </td>
                    <td class="px-4 py-3.5 text-right space-x-2 whitespace-nowrap">
                        <button type="button" onclick='openExpModal(@json($txn))' class="rounded-full border border-ink/25 px-2.5 py-1 font-mono-tech text-[9px] uppercase hover:bg-ink hover:text-white transition cursor-pointer">Edit</button>
                        <form action="{{ route('admin.expenses.delete', $txn) }}" method="POST" class="inline" onsubmit="return confirm('Delete transaction?')">@csrf @method('DELETE')<button class="text-muted hover:text-crimson font-mono-tech text-[10px] uppercase cursor-pointer">Del</button></form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- Edit Transaction Modal --}}
<div id="exp-edit-modal" class="hidden fixed inset-0 z-50 bg-ink/75 backdrop-blur-sm items-center justify-center p-4">
    <div class="bg-paper border border-ink/20 max-w-lg w-full p-7 relative">
        <button type="button" onclick="document.getElementById('exp-edit-modal').classList.add('hidden');document.getElementById('exp-edit-modal').classList.remove('flex')" class="absolute top-4 right-4 text-muted text-lg">✕</button>
        <h3 class="font-display text-2xl font-bold">Edit Transaction</h3>
        <form id="exp-edit-form" method="POST" class="mt-4 space-y-3">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-3">
                <select id="ee-type" name="type" class="border border-ink/25 bg-white px-3 py-2 text-xs"><option value="expense">Expense</option><option value="income">Income</option></select>
                <input id="ee-date" type="date" name="txn_date" required class="border border-ink/25 bg-white px-3 py-2 text-xs">
            </div>
            <input id="ee-title" type="text" name="title" required class="w-full border border-ink/25 bg-white px-3 py-2 text-xs">
            <div class="grid grid-cols-2 gap-3">
                <input id="ee-amt" type="number" step="0.01" name="amount" required class="border border-ink/25 bg-white px-3 py-2 text-xs">
                <input id="ee-cat" type="text" name="category" required class="border border-ink/25 bg-white px-3 py-2 text-xs">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <select id="ee-pay" name="payment_method" class="border border-ink/25 bg-white px-3 py-2 text-xs"><option>UPI</option><option>Bank</option><option>Card</option><option>Cash</option></select>
                <select id="ee-off" name="office" class="border border-ink/25 bg-white px-3 py-2 text-xs"><option>Pune</option><option>Satara</option><option>Shared</option><option>Remote</option></select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <input id="ee-vendor" type="text" name="vendor" placeholder="Vendor" class="border border-ink/25 bg-white px-3 py-2 text-xs">
                <input id="ee-ref" type="text" name="reference_no" placeholder="Ref #" class="border border-ink/25 bg-white px-3 py-2 text-xs">
            </div>
            <button type="submit" class="w-full rounded-full bg-crimson text-white py-3 font-mono-tech text-xs font-semibold uppercase cursor-pointer">Update Transaction</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openExpModal(t) {
    document.getElementById('exp-edit-form').action = '/admin/expenses/' + t.id;
    document.getElementById('ee-type').value = t.type;
    document.getElementById('ee-date').value = (t.txn_date || '').slice(0, 10);
    document.getElementById('ee-title').value = t.title || '';
    document.getElementById('ee-amt').value = t.amount || '';
    document.getElementById('ee-cat').value = t.category || '';
    document.getElementById('ee-pay').value = t.payment_method || 'UPI';
    document.getElementById('ee-off').value = t.office || 'Pune';
    document.getElementById('ee-vendor').value = t.vendor || '';
    document.getElementById('ee-ref').value = t.reference_no || '';
    const m = document.getElementById('exp-edit-modal');
    m.classList.remove('hidden'); m.classList.add('flex');
}
new Chart(document.getElementById('expCatChart'), {
    type: 'doughnut',
    data: {
        labels: @json($categoryTotals->keys()->values()),
        datasets: [{ data: @json($categoryTotals->values()), backgroundColor: ['#d90416','#0a0a0b','#52525b','#a80311','#9ca3af','#e4e4e7'], borderWidth: 0 }]
    },
    options: { plugins: { legend: { position: 'bottom', labels: { font: { size: 10 } } } } }
});
new Chart(document.getElementById('expOfficeChart'), {
    type: 'bar',
    data: {
        labels: @json($officeTotals->keys()->values()),
        datasets: [{ label: '₹ Spend', data: @json($officeTotals->values()), backgroundColor: '#d90416' }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});
</script>
@endpush
