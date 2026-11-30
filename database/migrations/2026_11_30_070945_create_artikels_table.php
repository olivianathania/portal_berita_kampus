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
        Schema::create('artikels', function (Blueprint $table) {
            $table->id();
			$table->foreignId('kategori_id')->constrained('kategoris')->restrictOnDelete();
			$table->foreignId('penulis_id')->constrained('penulis')->restrictOnDelete();
			$table->string('judul', 150);
			$table->text('isi');
			$table->enum('status', ['draft', 'terbit'])->default('draft');
			$table->date('tanggal_terbit')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('artikels');
    }
};
