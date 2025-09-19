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
        Schema::create('new_couriers', function (Blueprint $table) {
            $table->id();
            $table->string("sender_name");
            $table->string("sender_number");
            $table->string("sender_email");
            $table->string("receiver_name");
            $table->string("receiver_number");
            $table->string("receiver_email");
            $table->string("courier");
            $table->string("pick_address");
            $table->string("deliver_address");
            $table->string("agent");
            $table->string("message");
            $table->string("Track_id");
            $table->string("Status")->default("Pending");
            $table->string("Total_Amount")->default("XXXXXXXXX");
                        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('new_couriers');
    }
};
