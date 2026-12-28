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
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum("status", ["delivered", "cancelled", "pending", "waiting-delivery", "closed"])->default("pending");
            $table->timestamp('placed_on')->useCurrent();
            $table->timestamp('due_date')->nullable();
            $table->text("delivery_location"); // not null to know where to deliver
            $table->decimal("total", 10, 2); // 0 <=
            $table->decimal("penalty", 10, 2)->default(0); // 0 <= // to calculate fines on delay of return
            // $table->boolean("closed")->default(false); // becomes true when the user returns all the books of the corresponding order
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
