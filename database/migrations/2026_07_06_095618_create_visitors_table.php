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
        Schema::create('visitors', function (Blueprint $table) {
            $table->id();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('phone', 20);
            $table->string('email', 150)->nullable();
            $table->text('address')->nullable();
            $table->date('first_visit_date');
            $table->boolean('is_first_timer')->default(true);
            $table->foreignId('assigned_officer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('current_status', [
                'New/Assigned',
                'Contacted',
                'Visit Scheduled',
                'Visited',
                'Completed',
                'Pending Follow-up',
                'Not Interested/Closed',
            ])->default('New/Assigned');
            $table->boolean('status_locked_by_officer')->default(false);
            $table->boolean('fota_interest')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('last_escalated_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('current_status');
            $table->index('phone');
            $table->index('first_visit_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitors');
    }
};
