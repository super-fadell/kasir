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
  Schema::create('kasirs', function (Blueprint $table) {
    $table->string('id')->primary(); // primary key (otomatis)
    $table->string('nama');
    $table->string('email')->unique();
    $table->string('no_hp');
    $table->string('alamat')->nullable();
    $table->timestamps(); // created_at & updated_at
});
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kasirs');
    }
};
