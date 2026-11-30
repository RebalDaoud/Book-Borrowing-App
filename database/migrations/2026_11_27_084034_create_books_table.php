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
        Schema::create('books', function (Blueprint $table) {
            $table->string("id")->primary(); // which the ISBN of the book
            $table->string("title"); // not null
            $table->string("author")->nullable();
            $table->enum("genre", ['encyclopedia', 'comedy', 'adventure', 'history', 'other'])->default('other'); // shorter than category, hahaha
            $table->decimal("price", 8, 2); // not null // 0 <=
            $table->unsignedInteger("number_of_copies"); // not null// 0 <=
            $table->unsignedInteger("number_of_pages"); // not null// 0 <=
            $table->text("description")->nullable();
            $table->text("cover_photo")->nullable(); // from network
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
