<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('addresses', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        
        // Kolom yang error tadi (WAJIB ADA)
        $table->string('nama_penerima');
        $table->string('no_hp');
        
        // Kolom Wilayah (Sesuaikan panjang karakter IndoRegion)
        $table->char('province_id', 2);
        $table->char('regency_id', 4);
        $table->char('district_id', 7);
        $table->char('village_id', 10);
        
        $table->text('alamat_lengkap');
        $table->string('kode_pos')->nullable();
        $table->text('catatan')->nullable();
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
