<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rating_events', function (Blueprint $table): void {
            $table->foreignId('campaign_message_id')->nullable()->after('customer_id')->constrained()->nullOnDelete();
        });

        Schema::table('feedback_submissions', function (Blueprint $table): void {
            $table->foreignId('campaign_message_id')->nullable()->after('customer_id')->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('feedback_submissions', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('campaign_message_id');
        });

        Schema::table('rating_events', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('campaign_message_id');
        });
    }
};
