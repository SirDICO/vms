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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('staff_id')->unique()->comment('Service Number/Staff ID');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('rank')->nullable()->comment('Military/Police rank or position level');
            $table->string('appointment')->nullable()->comment('Official appointment/title');
            $table->string('phone')->nullable();
            $table->string('office_phone_number')->nullable();
            $table->string('department')->nullable();
            $table->enum('user_type', ['admin', 'receptionist', 'office_holder'])->default('office_holder');
            $table->boolean('is_active')->default(true);
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes for better performance
            $table->index(['user_type', 'is_active']);
            $table->index('staff_id');
            $table->index('department');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
