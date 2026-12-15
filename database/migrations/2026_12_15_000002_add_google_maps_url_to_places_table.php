<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('places', function (Blueprint $table): void {
            if (! Schema::hasColumn('places', 'google_maps_url')) {
                $table->string('google_maps_url', 255)->nullable()->after('longitude');
            }
        });
    }

    public function down(): void
    {
        Schema::table('places', function (Blueprint $table): void {
            if (Schema::hasColumn('places', 'google_maps_url')) {
                $table->dropColumn('google_maps_url');
            }
        });
    }
};
