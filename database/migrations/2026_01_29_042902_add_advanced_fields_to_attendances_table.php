<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->string('status')->change(); // Temporary change to allow expansion
            $table->dateTime('clock_out')->nullable()->after('scanned_at');
            $table->string('attachment_path')->nullable()->after('status');
            $table->text('notes')->nullable()->after('attachment_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn(['clock_out', 'attachment_path', 'notes']);
        });
    }
};
