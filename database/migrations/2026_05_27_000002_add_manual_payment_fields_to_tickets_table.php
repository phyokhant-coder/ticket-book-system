<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->string('payment_method')->nullable()->after('amount_cents');
            $table->string('payment_screenshot_path')->nullable()->after('payment_reference');
            $table->timestamp('submitted_at')->nullable()->after('status');
            $table->timestamp('confirmed_at')->nullable()->after('submitted_at');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn([
                'payment_method',
                'payment_screenshot_path',
                'submitted_at',
                'confirmed_at',
            ]);
        });
    }
};
