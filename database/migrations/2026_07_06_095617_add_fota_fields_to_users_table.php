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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'officer'])->default('officer')->after('email');
            $table->string('phone', 20)->nullable()->after('role');
            $table->string('assigned_group', 100)->nullable()->after('phone');
            $table->boolean('is_active')->default(true)->after('assigned_group');
            $table->index('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropColumn(['role', 'phone', 'assigned_group', 'is_active']);
        });
    }
};
