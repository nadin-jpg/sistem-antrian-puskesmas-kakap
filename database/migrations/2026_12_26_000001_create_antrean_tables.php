<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('polis', function (Blueprint $t) {
            $t->id();
            $t->string('nama');
            $t->string('kode', 3)->unique();
            $t->boolean('aktif')->default(true);
            $t->timestamps();
        });
        Schema::create('antreans', function (Blueprint $t) {
            $t->id();
            $t->foreignId('poli_id')->constrained()->cascadeOnDelete();
            $t->date('tanggal');
            $t->unsignedInteger('nomor');
            $t->string('nama_pasien');
            $t->string('status')->default('menunggu');
            $t->timestamp('dipanggil_at')->nullable();
            $t->timestamps();
            $t->unique(['poli_id', 'tanggal', 'nomor']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('antreans');
        Schema::dropIfExists('polis');
    }
};
