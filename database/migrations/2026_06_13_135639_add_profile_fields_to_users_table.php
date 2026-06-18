<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('website')->nullable()->after('location');
            $table->date('birthday')->nullable()->after('website');
            $table->json('interests')->nullable()->after('birthday');
            $table->string('cover_photo')->nullable()->after('interests');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['website', 'birthday', 'interests', 'cover_photo']);
        });
    }
};