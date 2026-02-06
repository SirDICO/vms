<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('tag_number')->unique();
            $table->enum('status', ['available', 'issued', 'lost', 'damaged', 'retired'])->default('available');
            $table->string('color')->nullable();
            $table->foreignId('current_visitor_id')->nullable()->constrained('visitors')->onDelete('set null');
            $table->foreignId('last_visitor_id')->nullable()->constrained('visitors')->onDelete('set null');
            $table->timestamp('last_issued_at')->nullable();
            $table->timestamp('last_returned_at')->nullable();
            $table->integer('usage_count')->default(0);
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('status');
            $table->index('tag_number');
            $table->index('last_issued_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('tags');
    }
};