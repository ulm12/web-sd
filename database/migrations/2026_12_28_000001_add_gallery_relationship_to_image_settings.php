<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('image_settings', function (Blueprint $table) {
            $table->foreignId('home_setting_id')
                ->nullable()
                ->constrained('home_settings')
                ->nullOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->index(['home_setting_id', 'sort_order']);
        });

        DB::table('home_settings')
            ->whereNotNull('image_path_id')
            ->get(['id', 'image_path_id'])
            ->each(function (object $homeSetting): void {
                DB::table('image_settings')
                    ->where('id', $homeSetting->image_path_id)
                    ->update([
                        'home_setting_id' => $homeSetting->id,
                        'sort_order' => 0,
                    ]);
            });
    }

    public function down(): void
    {
        Schema::table('image_settings', function (Blueprint $table) {
            $table->dropIndex(['home_setting_id', 'sort_order']);
            $table->dropForeign(['home_setting_id']);
            $table->dropColumn(['home_setting_id', 'sort_order']);
        });
    }
};
