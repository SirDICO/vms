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
        Schema::create('visitor_logs', function (Blueprint $table) {
             $table->id();
            $table->foreignId('visitor_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('action', [
                'created',
                'check_in', 
                'check_out', 
                'rescheduled',
                'note_added',
                'status_changed',
                'cancelled',
                'meeting_started',
                'meeting_ended',
                'visitor_waiting',
                'tag_issued',
                'id_verified',
                'photo_captured'
            ]);
            $table->string('old_status')->nullable();
            $table->string('new_status')->nullable();
            $table->text('details')->nullable()->comment('JSON data with action details');
            $table->ipAddress('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
            
            // Indexes for performance
            $table->index(['visitor_id', 'created_at']);
            $table->index(['user_id', 'created_at']);
            $table->index('action');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitor_logs');
    }
};
