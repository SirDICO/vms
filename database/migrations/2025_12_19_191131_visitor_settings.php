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
        Schema::create('visitor_settings', function (Blueprint $table) {
            $table->id();
            $table->string('setting_key')->unique();
            $table->text('setting_value')->nullable();
            $table->string('setting_type')->default('string')->comment('string, integer, boolean, json');
            $table->string('category')->default('general');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Insert default visitor settings
        DB::table('visitor_settings')->insert([
            [
                'setting_key' => 'auto_generate_visitor_code',
                'setting_value' => 'true',
                'setting_type' => 'boolean',
                'category' => 'code_generation',
                'description' => 'Automatically generate visitor code',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'setting_key' => 'visitor_code_prefix',
                'setting_value' => 'VIS',
                'setting_type' => 'string',
                'category' => 'code_generation',
                'description' => 'Prefix for visitor codes',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'setting_key' => 'require_photo_on_checkin',
                'setting_value' => 'true',
                'setting_type' => 'boolean',
                'category' => 'checkin',
                'description' => 'Require photo capture during check-in',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'setting_key' => 'require_id_verification',
                'setting_value' => 'false',
                'setting_type' => 'boolean',
                'category' => 'checkin',
                'description' => 'Require ID verification',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'setting_key' => 'default_visit_type',
                'setting_value' => 'official',
                'setting_type' => 'string',
                'category' => 'general',
                'description' => 'Default visit type for new visitors',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'setting_key' => 'auto_checkout_after_hours',
                'setting_value' => '8',
                'setting_type' => 'integer',
                'category' => 'checkout',
                'description' => 'Automatically check out visitors after X hours',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'setting_key' => 'max_waiting_time_minutes',
                'setting_value' => '60',
                'setting_type' => 'integer',
                'category' => 'waiting',
                'description' => 'Maximum allowed waiting time in minutes',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'setting_key' => 'notify_on_long_wait',
                'setting_value' => 'true',
                'setting_type' => 'boolean',
                'category' => 'waiting',
                'description' => 'Notify when visitor has been waiting too long',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'setting_key' => 'long_wait_threshold_minutes',
                'setting_value' => '30',
                'setting_type' => 'integer',
                'category' => 'waiting',
                'description' => 'Threshold for considering a wait as "long"',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitor_settings');
    }
};
