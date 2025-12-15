<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('recipient_name');     // nama penerima
            $table->string('phone');              // no HP
            $table->text('address');              // alamat lengkap
            $table->string('province');           // provinsi
            $table->string('city');               // kota/kabupaten
            $table->string('district');           // kecamatan
            $table->string('postal_code');
            $table->boolean('is_primary')->default(false); // alamat utama?
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};