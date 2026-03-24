<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('feedback_submissions', function (Blueprint $table) {
            $table->string('status')->default('new')->after('message');
            $table->text('internal_notes')->nullable()->after('status');
            $table->string('follow_up_status')->nullable()->after('internal_notes');
            $table->timestamp('follow_up_due_at')->nullable()->after('follow_up_status');
            $table->timestamp('last_contacted_at')->nullable()->after('follow_up_due_at');
            $table->index(['business_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('feedback_submissions', function (Blueprint $table) {
            $table->dropIndex(['business_id', 'status']);
            $table->dropColumn([
                'status',
                'internal_notes',
                'follow_up_status',
                'follow_up_due_at',
                'last_contacted_at',
            ]);
        });
    }
};
