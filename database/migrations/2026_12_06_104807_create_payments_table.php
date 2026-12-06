<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('payable_type', 40);
            $table->unsignedBigInteger('payable_id');
            $table->string('method', 30)->default('cash');
            $table->decimal('amount', 14, 2);
            $table->string('reference_no', 100)->nullable();
            $table->timestamp('paid_at');
            $table->string('note', 255)->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'payable_type', 'payable_id']);
            $table->index(['tenant_id', 'branch_id', 'paid_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
