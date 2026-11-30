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
        // this table is for users' favourite books
        Schema::create('book_user', function (Blueprint $table) {
            $table->id();
            $table->unique(['user_id', 'book_id']); // not allowing the user to favour the same book twice
            $table->foreignId("user_id")->constrained("users")->cascadeOnDelete();
            $table->foreignId("book_id")->constrained("books")->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('book_user');
    }
};
