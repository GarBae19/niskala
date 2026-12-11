<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_issues', function (Blueprint $table) {
            $table->id();
            $table->string('type', 40)->index(); // double_payment, amount_mismatch, unknown_order, status_ignored, cancel_paid
            $table->foreignId('pesanan_id')->nullable()->constrained()->nullOnDelete();
            $table->string('order_code')->nullable()->index();
            $table->string('transaction_id')->nullable();
            $table->text('message');
            $table->json('payload')->nullable();
            $table->string('status', 20)->default('open')->index(); // open | resolved
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->text('resolution_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_issues');
    }
};