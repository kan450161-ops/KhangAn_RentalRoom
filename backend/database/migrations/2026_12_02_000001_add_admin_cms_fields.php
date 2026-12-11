<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('amenities', function (Blueprint $table) {
            $table->enum('status', ['active', 'inactive'])->default('active');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->enum('status', ['visible', 'hidden'])->default('visible');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->enum('audience', ['all', 'tenants', 'landlords'])->default('all');
            $table->enum('status', ['draft', 'sent'])->default('sent');
            $table->unsignedInteger('recipient_count')->default(0);
        });

        Schema::table('rooms', function (Blueprint $table) {
            $table->text('rejection_reason')->nullable();
        });

        Schema::table('rental_requests', function (Blueprint $table) {
            $table->text('admin_note')->nullable();
        });

        Schema::table('deposits', function (Blueprint $table) {
            $table->text('admin_note')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropColumn('rejection_reason');
        });

        Schema::table('deposits', function (Blueprint $table) {
            $table->dropColumn('admin_note');
        });

        Schema::table('rental_requests', function (Blueprint $table) {
            $table->dropColumn('admin_note');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->dropColumn(['audience', 'status', 'recipient_count']);
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('amenities', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
