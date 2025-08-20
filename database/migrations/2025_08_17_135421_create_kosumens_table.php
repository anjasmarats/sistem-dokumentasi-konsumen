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
        Schema::create('kosumens', function (Blueprint $table) {
            $table->id();
            $table->string("nama",40);
            $table->string("jenis_kelamin",10);
            $table->text("alamat",100);
            $table->string("no_hp",16);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kosumens');
    }
};
