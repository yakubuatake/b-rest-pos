<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('theme')->default('green')->after('receipt_footer');
            $table->string('currency', 10)->default('NGN')->after('theme');
            $table->string('receipt_size', 10)->default('80mm')->after('currency');
            $table->unsignedInteger('low_stock_threshold')->default(5)->after('receipt_size');
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'theme',
                'currency',
                'receipt_size',
                'low_stock_threshold',
            ]);
        });
    }
};