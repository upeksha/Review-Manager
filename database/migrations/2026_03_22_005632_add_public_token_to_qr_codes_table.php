<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('qr_codes', function (Blueprint $table) {
            $table->string('token')->nullable()->after('slug');
        });

        DB::table('qr_codes')->orderBy('id')->get()->each(function (object $qrCode): void {
            DB::table('qr_codes')
                ->where('id', $qrCode->id)
                ->update(['token' => Str::lower(Str::random(12))]);
        });

        Schema::table('qr_codes', function (Blueprint $table) {
            $table->unique('token');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('qr_codes', function (Blueprint $table) {
            $table->dropUnique(['token']);
            $table->dropColumn('token');
        });
    }
};
