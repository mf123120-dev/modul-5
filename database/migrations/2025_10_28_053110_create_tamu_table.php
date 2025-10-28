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
        Schema::create('tamu_', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nokamar');
            $table->string('tglin');
            $table->string('tglo');
            $table->string('statuspembayaran');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tamu_');
    }
};
