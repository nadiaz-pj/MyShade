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
        Schema::create('cushions', function (Blueprint $table) {
            $table->id('id_cushion');
            $table->foreignId('id_admin')
                  ->constrained('admins', 'id_admin')
                  ->onDelete('cascade');
            $table->string('nama_product');
            $table->string('jenis');
            $table->string('nama_shade');
            $table->string('skintone');
            $table->string('undertone');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cushions');
    }
};
