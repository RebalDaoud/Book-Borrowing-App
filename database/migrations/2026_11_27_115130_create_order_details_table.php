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
        Schema::create('order_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId("order_id")->nullable()->constrained("orders")->nullOnDelete();
            $table->foreignId("book_id")->nullable()->constrained("books")->nullOnDelete();
            $table->unsignedInteger("copies")->default(1);
            $table->enum("book_state", ["loaned", "returned"])->default("loaned"); // I shoould have made this a boolean
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_details');
    }
};
