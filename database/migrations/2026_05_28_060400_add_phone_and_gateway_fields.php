<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 20)->nullable()->after('email');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->string('gateway', 50)->nullable()->after('status');
            $table->text('gateway_data')->nullable()->after('gateway');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('phone');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['gateway', 'gateway_data']);
        });
    }
};
