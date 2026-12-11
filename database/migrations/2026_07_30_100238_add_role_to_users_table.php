<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->enum('role', ['admin', 'customer'])->default('customer');
            });
        }
    }

    public function down(): void
    {
        // Kolom role dimiliki oleh migrasi create_users_table,
        // jadi jangan di-drop dari sini.
    }
};