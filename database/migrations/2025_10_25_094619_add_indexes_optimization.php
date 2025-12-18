<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            // Add composite indexes for better query performance
            $table->index(['status', 'user_id']);
            $table->index(['category_id', 'status']);
            $table->index(['user_id', 'created_at']);
            $table->index(['rating', 'status']);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->index(['user_id', 'name']);
        });

        Schema::table('reading_progress', function (Blueprint $table) {
            $table->index(['user_id', 'last_read_at']);
            $table->index(['book_id', 'user_id']);
        });

        Schema::table('reading_goals', function (Blueprint $table) {
            $table->index(['user_id', 'year']);
            $table->index(['is_completed', 'year']);
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropIndex(['status', 'user_id']);
            $table->dropIndex(['category_id', 'status']);
            $table->dropIndex(['user_id', 'created_at']);
            $table->dropIndex(['rating', 'status']);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'name']);
        });

        Schema::table('reading_progress', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'last_read_at']);
            $table->dropIndex(['book_id', 'user_id']);
        });

        Schema::table('reading_goals', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'year']);
            $table->dropIndex(['is_completed', 'year']);
        });
    }
};
