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
    Schema::create('articles', function (Blueprint $table) {
        $table->id();
        $table->string('title');       // For the article title [cite: 13]
        $table->text('content');       // For the article body [cite: 13]
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Links article to user [cite: 17]
        $table->timestamps();          // Creation date [cite: 20]
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
