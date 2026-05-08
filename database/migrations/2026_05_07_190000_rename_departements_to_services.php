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
        // 1. Rename departements table to services
        Schema::rename('departements', 'services');

        // 2. Add service_id to specialites table
        Schema::table('specialites', function (Blueprint $バランス) {
            $バランス->foreignId('service_id')->nullable()->after('id')->constrained('services')->onDelete('cascade');
        });

        // 3. Rename departement_id to service_id in users table
        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('departement_id', 'service_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('service_id', 'departement_id');
        });

        Schema::table('specialites', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
            $table->dropColumn('service_id');
        });

        Schema::rename('services', 'departements');
    }
};
