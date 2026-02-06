<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique()->index()->comment('Setting key/name');
            $table->text('value')->nullable()->comment('Setting value');
            $table->string('display_name')->nullable()->comment('User-friendly name');
            $table->text('description')->nullable()->comment('Detailed description');
            $table->enum('data_type', [
                'string', 
                'integer', 
                'float', 
                'boolean', 
                'array', 
                'json', 
                'text',
                'datetime',
                'time',
                'date'
            ])->default('string')->comment('Data type for value');
            $table->enum('input_type', [
                'text',
                'textarea',
                'number',
                'email',
                'password',
                'select',
                'checkbox',
                'radio',
                'date',
                'time',
                'datetime-local',
                'color',
                'file',
                'switch'
            ])->default('text')->comment('Input type for admin panel');
            $table->json('options')->nullable()->comment('Options for select/radio inputs (JSON array)');
            $table->string('category')->default('general')->index()->comment('Category/Group');
            $table->string('subcategory')->nullable()->index()->comment('Subcategory for organization');
            $table->integer('sort_order')->default(0)->comment('Display order in admin panel');
            $table->boolean('is_public')->default(false)->comment('Publicly accessible via API?');
            $table->boolean('is_encrypted')->default(false)->comment('Should value be encrypted?');
            $table->boolean('is_required')->default(false)->comment('Is this setting required?');
            $table->string('validation_rules')->nullable()->comment('Validation rules for admin input');
            $table->json('metadata')->nullable()->comment('Additional metadata (JSON)');
            $table->string('module')->default('core')->comment('Module/Feature this belongs to');
            $table->boolean('is_system')->default(false)->comment('Is this a system setting (cannot be deleted)?');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            
            // Composite indexes
            $table->index(['category', 'subcategory']);
            $table->index(['module', 'category']);
            $table->index(['is_public', 'category']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('system_settings');
    }
};