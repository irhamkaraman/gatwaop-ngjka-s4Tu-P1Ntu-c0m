<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anyone_id')->constrained()->onDelete('cascade');
            $table->foreignId('subscription_plan_id')->constrained()->onDelete('cascade');
            $table->string('payment_id')->nullable();
            $table->string('reference_id')->unique();
            $table->integer('amount');
            $table->integer('tax');
            $table->integer('total_amount');
            $table->string('payment_method');
            $table->json('payment_details')->nullable();
            $table->enum('status', ['pending', 'paid', 'failed', 'expired'])->default('pending');
            $table->text('payment_url')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->timestamps();

            $table->index(['anyone_id', 'status']);
            $table->index(['reference_id']);
            $table->index(['payment_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('payment_transactions');
    }
};
