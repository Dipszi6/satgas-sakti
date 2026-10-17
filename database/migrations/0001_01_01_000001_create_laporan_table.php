<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('laporan', function (Blueprint $table) {
            $table->id();

            $table->string('ticket_id', 20)->unique();
            $table->string('pin_hash');

            $table->boolean('is_anonim')->default(true);
            $table->text('kontak_nama')->nullable();
            $table->text('kontak_telepon')->nullable();
            $table->text('kontak_email')->nullable();

            // Detail kejadian
            $table->string('kategori');
            $table->string('subjek', 150);
            $table->text('kronologi');                    
            $table->date('tanggal_kejadian')->nullable();

            // Penanganan
            $table->string('status')->default('diterima');   
            $table->string('urgensi')->nullable();          
            $table->foreignId('petugas_id')->nullable()->constrained('users')->nullOnDelete();

            // Persetujuan
            $table->timestamp('consent_at');
            $table->timestamp('selesai_at')->nullable();
            $table->timestamp('dianonimkan_at')->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('urgensi');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};