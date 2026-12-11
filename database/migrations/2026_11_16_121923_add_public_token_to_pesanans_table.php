<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    

public function up(): void
{
    Schema::table('pesanans', function (Blueprint $table) {
        $table->string('public_token', 32)->nullable()->unique()->after('order_code');
    });

    // isi token untuk pesanan yang sudah ada
    DB::table('pesanans')->whereNull('public_token')->orderBy('id')->each(function ($p) {
        DB::table('pesanans')->where('id', $p->id)
            ->update(['public_token' => Str::random(24)]);
    });
}

public function down(): void
{
    Schema::table('pesanans', fn (Blueprint $t) => $t->dropColumn('public_token'));
}
};
