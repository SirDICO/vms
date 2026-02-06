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
        Schema::create('meeting_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visitor_id')->constrained()->onDelete('cascade');
            $table->foreignId('office_holder_id')->constrained('users')->onDelete('cascade');
            $table->text('notes');
            $table->enum('meeting_type', ['in_person', 'phone', 'virtual'])->default('in_person');
            $table->enum('importance', ['low', 'medium', 'high', 'critical'])->default('medium');
            $table->string('follow_up_action')->nullable();
            $table->datetime('follow_up_date')->nullable();
            $table->boolean('requires_follow_up')->default(false);
            $table->enum('meeting_outcome', [
                'successful',
                'needs_follow_up',
                'unsuccessful',
                'rescheduled',
                'partial_success'
            ])->nullable();
            $table->string('decision_taken')->nullable();
            $table->json('action_items')->nullable()->comment('JSON array of action items');
            $table->json('attachments')->nullable()->comment('JSON array of file paths');
            $table->boolean('is_confidential')->default(false);
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index(['visitor_id', 'created_at']);
            $table->index(['office_holder_id', 'created_at']);
            $table->index('follow_up_date');
            $table->index(['requires_follow_up', 'follow_up_date']);
            $table->index('importance');
            $table->index('meeting_outcome');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meeting_notes');
    }
};
