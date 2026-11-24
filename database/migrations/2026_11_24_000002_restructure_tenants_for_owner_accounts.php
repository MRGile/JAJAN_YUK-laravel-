<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->foreignId('owner_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->unique('owner_id');
        });

        Schema::table('tenants', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropColumn(['owner_name', 'owner_email', 'owner_phone', 'location', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->string('owner_name', 120)->nullable();
            $table->string('owner_email')->nullable();
            $table->string('owner_phone', 30)->nullable();
            $table->string('location', 160)->nullable();
            $table->string('status', 20)->default('pending')->index();
        });

        Schema::table('tenants', function (Blueprint $table) {
            $table->dropUnique(['owner_id']);
            $table->dropConstrainedForeignId('owner_id');
        });
    }
};
