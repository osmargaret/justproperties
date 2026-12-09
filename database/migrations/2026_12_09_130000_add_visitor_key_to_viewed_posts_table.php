<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('viewed_posts', function (Blueprint $table) {
            $table->string('visitor_key', 64)->nullable()->after('post_id');
        });

        DB::table('viewed_posts')->orderBy('id')->lazyById()->each(function (object $row) {
            DB::table('viewed_posts')->where('id', $row->id)->update([
                'visitor_key' => 'user:'.$row->user_id,
            ]);
        });

        Schema::table('viewed_posts', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        Schema::table('viewed_posts', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->change();
            $table->string('visitor_key', 64)->nullable(false)->change();
            $table->unique(['post_id', 'visitor_key']);
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('viewed_posts', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropUnique(['post_id', 'visitor_key']);
        });

        DB::table('viewed_posts')->whereNull('user_id')->delete();

        Schema::table('viewed_posts', function (Blueprint $table) {
            $table->dropColumn('visitor_key');
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }
};
