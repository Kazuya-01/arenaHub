<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('sender_name')->nullable()->change();
            $table->string('sender_bank')->nullable()->change();
            $table->string('payment_proof')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('sender_name')->nullable(false)->change();
            $table->string('sender_bank')->nullable(false)->change();
            $table->string('payment_proof')->nullable(false)->change();
        });
    }
};
