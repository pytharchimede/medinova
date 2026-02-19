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
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('patient_code')->unique();
            $table->string('lastname');
            $table->string('firstname');
            $table->string('gender');
            $table->string('phone')->nullable();
            $table->string('profession')->nullable();
            $table->string('residence')->nullable();

            $table->enum('entry_type', ['consultation', 'hospitalisation']);

            $table->foreignId('hospital_id')->constrained()->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
