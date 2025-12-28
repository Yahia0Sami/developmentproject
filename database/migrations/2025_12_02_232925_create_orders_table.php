<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            // Foreign key linking to the customer (users table). Assuming 'users' table exists.
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->dateTime('date')->nullable();
            $table->decimal('total_price', 8, 2)->default(0.00);
            $table->enum('status', ['Pending', 'Processing', 'Completed', 'Rejected'])->default('Pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
