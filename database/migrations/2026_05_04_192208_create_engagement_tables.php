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
        // Domain model for Engagement
        Schema::create('user_quotes', function (Blueprint $table) {
            $table->id();
            $table->string('user_id');
            $table->text('quote_text');
            $table->string('quote_author');
            $table->string('check_in_id');
            $table->timestamps();
        });

        // Read Model (CQRS) optimized for dashboard
        Schema::create('user_access_dashboard', function (Blueprint $table) {
            $table->id();
            $table->string('user_id');
            $table->string('gate_id');
            $table->text('quote');
            $table->string('author');
            $table->timestamp('accessed_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_quotes');
        Schema::dropIfExists('user_access_dashboard');
    }
};
