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
        Schema::create('outreach_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visitor_id')->constrained('visitors')->cascadeOnDelete();
            $table->foreignId('officer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('attempt_type', ['call', 'text', 'visit']);
            $table->dateTime('attempt_date');
            $table->boolean('connected')->nullable();
            $table->boolean('fota_discussed')->nullable();
            $table->boolean('visit_scheduled')->nullable();
            $table->dateTime('scheduled_visit_date')->nullable();
            $table->boolean('sms_sent')->nullable();
            $table->text('sms_content')->nullable();
            $table->string('sms_provider_message_id')->nullable();
            $table->boolean('visited')->nullable();
            $table->text('conversation_summary')->nullable();
            $table->text('spiritual_notes')->nullable();
            $table->boolean('not_interested')->default(false);
            $table->date('next_follow_up_date')->nullable();
            $table->text('feedback_notes')->nullable();
            $table->timestamps();

            $table->index('attempt_date');
            $table->index('next_follow_up_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('outreach_logs');
    }
};
