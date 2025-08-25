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
    Schema::create('pendaftarans', function (Blueprint $table) {
        $table->id();
        $table->string('nama', 100);
        $table->string('email', 100)->unique();
        $table->string('no_hp', 20);
        $table->text('alamat');
        $table->string('nomor_antrian', 10)->nullable(); // format 001, 002, dst
        $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};
