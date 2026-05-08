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
        // Add service_id to doctors table
        Schema::table('doctors', function (Blueprint $table) {
            $table->foreignId('service_id')->nullable()->after('user_id')->constrained('services')->onDelete('set null');
        });

        // Add service_id and type to messages table for routing
        Schema::table('messages', function (Blueprint $table) {
            $table->foreignId('service_id')->nullable()->after('receiver_id')->constrained('services')->onDelete('set null');
            $table->string('subject')->nullable()->after('service_id');
            $table->string('priority')->default('normal')->after('message'); // normal, urgent
            $table->string('status')->default('received')->after('priority'); // received, in_progress, resolved
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
            $table->dropColumn(['service_id', 'subject', 'priority', 'status']);
        });

        Schema::table('doctors', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
            $table->dropColumn('service_id');
        });
    }
};
