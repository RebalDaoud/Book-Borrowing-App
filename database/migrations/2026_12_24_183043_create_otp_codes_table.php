<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('otp_codes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('code_hash'); //for hash the code in database
            $table->unsignedTinyInteger('attempts')->default(0); //for tracking failed attempts
            $table->unsignedTinyInteger('max_attempts')->default(5); //for setting the maximum allowed attempts
            $table->timestamp('expires_at'); //for setting the expiration time of the OTP
            $table->timestamp('consumed_at')->nullable(); //for tracking when the OTP is consumed
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('otp_codes');
    }
};