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
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nip')->nullable();
            $table->string('nidn')->nullable();
            $table->enum('position', ['Dosen', 'Tendik', 'Kepala Prodi', 'Sekretaris Prodi'])->default('Dosen');
            $table->string('rank')->nullable(); // Jabatan Akademik
            $table->string('education')->nullable(); // S1, S2, S3
            $table->string('expertise')->nullable(); // Bidang keahlian
            $table->string('photo')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('research_interest')->nullable();
            $table->text('biography')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};
