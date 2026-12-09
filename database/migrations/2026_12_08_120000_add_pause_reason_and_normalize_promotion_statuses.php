<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('promotions', function (Blueprint $table) {
            $table->text('pause_reason')->nullable()->after('status');
        });

        DB::table('promotions')->where('status', 'pending_payment')->update(['status' => 'pending']);
        DB::table('promotions')->where('status', 'pending_content')->update(['status' => 'processing']);
        DB::table('promotions')->whereIn('status', ['inactive', 'expired'])->update([
            'status' => 'paused',
            'pause_reason' => 'Legacy status migrated to paused',
        ]);
    }

    public function down(): void
    {
        Schema::table('promotions', function (Blueprint $table) {
            $table->dropColumn('pause_reason');
        });
    }
};