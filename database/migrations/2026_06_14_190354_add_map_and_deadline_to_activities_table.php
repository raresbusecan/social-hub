<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->double('latitude', 10, 8)->nullable()->after('location');
            $table->double('longitude', 11, 8)->nullable()->after('latitude');
            $table->dateTime('confirmation_deadline')->nullable()->after('ends_at');
            $table->string('status')->default('pending_participants')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude', 'confirmation_deadline']);
            $table->string('status')->default('active')->change();
        });
    }
};
