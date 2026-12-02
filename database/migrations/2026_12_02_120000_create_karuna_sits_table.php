<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('karuna_sits', function (Blueprint $table) {
            $table->id();
            $table->string('practice_name');
            $table->date('sat_on')->nullable();
            $table->string('held_who');
            $table->unsignedInteger('minutes')->default(0);
            $table->boolean('metta')->default(false);
            $table->string('place_name');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('karuna_sits');
    }
};
