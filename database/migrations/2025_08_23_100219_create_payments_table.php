<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
Schema::create('payments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('package_id')->constrained()->onDelete('cascade');
    $table->string('status')->default('pending'); // pending, success, failed
    $table->decimal('amount', 10, 2);
    $table->string('transaction_id')->nullable(); // later for Mpesa
    $table->timestamps();
});


return new class extends Migration
{
    
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
