<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('places', function (Blueprint $table) {
            if (! Schema::hasColumn('places', 'avg_total_score')) {
                $table->decimal('avg_total_score', 3, 2)->default(0.00)->after('avg_rating');
            }
            if (! Schema::hasColumn('places', 'latitude')) {
                $table->decimal('latitude', 10, 8)->nullable()->after('description');
            }
            if (! Schema::hasColumn('places', 'longitude')) {
                $table->decimal('longitude', 11, 8)->nullable()->after('latitude');
            }
            if (! Schema::hasColumn('places', 'price_range')) {
                $table->string('price_range', 30)->nullable()->after('longitude');
            }
            if (! Schema::hasColumn('places', 'cover_image')) {
                $table->string('cover_image')->nullable()->after('price_range');
            }
            if (! Schema::hasColumn('places', 'gallery')) {
                $table->json('gallery')->nullable()->after('cover_image');
            }
            if (! Schema::hasColumn('places', 'facilities')) {
                $table->json('facilities')->nullable()->after('gallery');
            }
            if (! Schema::hasColumn('places', 'operational_hours')) {
                $table->string('operational_hours', 100)->nullable()->after('facilities');
            }
            if (! Schema::hasColumn('places', 'phone')) {
                $table->string('phone', 30)->nullable()->after('operational_hours');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('places', function (Blueprint $table) {
            $columns = [
                'phone',
                'operational_hours',
                'facilities',
                'gallery',
                'cover_image',
                'price_range',
                'longitude',
                'latitude',
                'avg_total_score',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('places', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
