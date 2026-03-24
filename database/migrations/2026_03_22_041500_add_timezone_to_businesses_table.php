<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('businesses', function (Blueprint $table): void {
            $table->string('timezone')->default(config('app.timezone', 'UTC'))->after('google_review_url');
        });

        DB::table('businesses')
            ->whereNull('timezone')
            ->update(['timezone' => config('app.timezone', 'UTC')]);
    }

    public function down(): void
    {
        Schema::table('businesses', function (Blueprint $table): void {
            $table->dropColumn('timezone');
        });
    }
};
