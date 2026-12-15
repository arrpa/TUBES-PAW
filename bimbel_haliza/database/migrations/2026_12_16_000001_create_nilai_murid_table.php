<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilai_murid', function (Blueprint $table) {
            $table->id();
            $table->foreignId('murid_id')->constrained('murid')->cascadeOnDelete();
            $table->foreignId('guru_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('mata_pelajaran', 100);
            $table->string('kategori', 20);
            $table->decimal('skor', 5, 2);
            $table->text('catatan')->nullable();
            $table->date('tanggal_penilaian');
            $table->timestamps();

            $table->index(['murid_id', 'tanggal_penilaian']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai_murid');
    }
};
