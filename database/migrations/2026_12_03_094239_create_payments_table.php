<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('milestone_title'); // e.g., 40% Advance, Final Delivery
            $table->decimal('amount', 12, 2); // Base amount
            $table->decimal('gst_amount', 12, 2)->default(0); // 18% GST
            $table->decimal('total_amount', 12, 2); // Base + GST
            $table->string('payment_mode')->default('UPI / Bank Transfer'); // UPI, NEFT, Cash, Razorpay
            $table->string('status')->default('Paid'); // Paid, Pending
            $table->date('paid_date');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};