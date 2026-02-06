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
            $table->string('visitor_code')->unique()->comment('Unique visitor identifier');
            $table->string('full_name');
            $table->string('email')->nullable();
            $table->string('phone');
            $table->string('company')->nullable();
            $table->enum('visit_type', ['personal', 'official'])->default('official');
            $table->text('purpose');
            $table->text('address')->nullable();
            $table->foreignId('to_see_user_id')->constrained('users')->comment('Office holder to see');
            $table->foreignId('checked_in_by')->nullable()->constrained('users')->comment('Receptionist who checked in');
            $table->foreignId('checked_out_by')->nullable()->constrained('users')->comment('Receptionist who checked out');
            $table->datetime('scheduled_time')->nullable()->comment('Scheduled meeting time');
            $table->datetime('check_in_time')->nullable()->comment('Actual check-in time');
            $table->datetime('check_out_time')->nullable()->comment('Actual check-out time');
            $table->enum('status', [
                'scheduled', 
                'waiting', 
                'checked_in', 
                'checked_out', 
                'no_show', 
                'cancelled',
                'in_meeting'
            ])->default('scheduled')->comment('Visitor status');
            $table->string('visitor_tag_number')->unique()->nullable();
            $table->string('live_image_path')->nullable()->comment('Photo taken at check-in');
            $table->string('id_image_path')->nullable()->comment('ID document photo');
            $table->text('notes')->nullable();
            $table->integer('duration_minutes')->nullable()->comment('Calculated duration in minutes');
            $table->datetime('meeting_start_time')->nullable()->comment('When meeting actually started');
            $table->datetime('meeting_end_time')->nullable()->comment('When meeting actually ended');
            $table->integer('waiting_time_minutes')->nullable()->comment('Time spent waiting before meeting');
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes for performance
            $table->index(['status', 'check_in_time']);
            $table->index(['to_see_user_id', 'check_in_time']);
            $table->index('visitor_code');
            $table->index('visitor_tag_number');
            $table->index(['visit_type', 'check_in_time']);
            $table->index('check_in_time');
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
