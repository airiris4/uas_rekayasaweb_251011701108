
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lowongan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('perusahaan_id')->constrained('perusahaan')->cascadeOnDelete();
            $table->foreignId('bidang_id')->constrained('bidang')->restrictOnDelete();
            $table->string('judul');
            $table->text('deskripsi');
            $table->date('batas_waktu');
            $table->enum('status', ['aktif', 'ditutup'])->default('aktif');
            $table->timestamps();

            $table->index(['status', 'batas_waktu']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lowongan');
    }
};
