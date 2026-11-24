<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('student')->index();
            $table->string('gender', 20)->nullable();
            $table->string('phone', 30)->nullable();
            $table->foreignId('tenant_id')->nullable()->after('phone')->constrained()->nullOnDelete();
            $table->string('nisn', 30)->nullable()->unique();
            $table->string('class_name', 80)->nullable();
            $table->string('status', 20)->default('active')->index();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('tenant_id');
            $table->dropUnique(['nisn']);
            $table->dropIndex(['role']);
            $table->dropIndex(['status']);
            $table->dropColumn(['role', 'gender', 'phone', 'nisn', 'class_name', 'status']);
        });
    }
};
