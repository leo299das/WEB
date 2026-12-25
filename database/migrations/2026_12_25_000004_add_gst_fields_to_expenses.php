<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->decimal('gst_rate', 5, 2)->default(18.00)->after('amount'); // 0, 5, 12, 18, 28
            $table->string('gst_type')->default('intra')->after('gst_rate'); // intra (CGST+SGST) | inter (IGST) | exempt
            $table->decimal('gst_amount', 12, 2)->default(0)->after('gst_type');
            $table->boolean('is_itc_eligible')->default(true)->after('gst_amount');
            $table->string('sac_hsn')->default('998314')->after('is_itc_eligible');
        });

        // Backfill realistic Indian GST amounts on existing seeded entries (assuming amount is GST-inclusive or base)
        $rows = DB::table('expenses')->get();
        foreach ($rows as $row) {
            $rate = in_array($row->category, ['Travel', 'Salaries']) ? 0.0 : 18.0;
            $type = $row->office === 'Shared' ? 'inter' : 'intra';
            $sac = match ($row->category) {
                'Agency Retainer', 'Marketing Ads' => '998361',
                'Office Rent' => '997212',
                'Cloud & Infra', 'Software Tools' => '998315',
                default => '998314',
            };
            $gst = $rate > 0 ? round(((float) $row->amount * $rate) / (100 + $rate), 2) : 0;
            $itc = $row->type === 'expense' && $rate > 0 && ! in_array($row->category, ['Travel', 'Operations']);

            DB::table('expenses')->where('id', $row->id)->update([
                'gst_rate' => $rate,
                'gst_type' => $type,
                'gst_amount' => $gst,
                'is_itc_eligible' => $itc,
                'sac_hsn' => $sac,
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropColumn(['gst_rate', 'gst_type', 'gst_amount', 'is_itc_eligible', 'sac_hsn']);
        });
    }
};
