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
    Schema::table('orders', function (Blueprint $table) {
        // Ubah jadi string agar bisa menampung status apa saja
        $table->string('status', 50)->change();
    });
}

public function down()
{
    // Kembalikan ke enum jika rollback (sesuaikan dengan enum lama kamu)
    // $table->enum('status', ['pending', 'paid', '...'])->change();
}
};
