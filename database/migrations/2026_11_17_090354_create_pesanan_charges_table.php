<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan_charges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained()->cascadeOnDelete();
            $table->string('order_code')->unique();
            $table->unsignedBigInteger('gross_amount');
            $table->unsignedBigInteger('discount_amount')->default(0);
            $table->foreignId('voucher_id')->nullable()->constrained('vouchers')->nullOnDelete();
            $table->timestamps();
        });

        // Backfill dari pesanan yang sudah punya transaksi
        DB::table('pesanans')
            ->whereNotNull('order_code')->whereNotNull('gross_amount')
            ->orderBy('id')
            ->each(function ($p) {
                DB::table('pesanan_charges')->insert([
                    'pesanan_id'      => $p->id,
                    'order_code'      => $p->order_code,
                    'gross_amount'    => $p->gross_amount,
                    'discount_amount' => $p->discount_amount ?? 0,
                    'voucher_id'      => $p->voucher_id,
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ]);
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan_charges');
    }
};