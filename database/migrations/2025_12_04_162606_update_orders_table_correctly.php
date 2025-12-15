<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {

            // Tambahkan order_number setelah id
            if (!Schema::hasColumn('orders', 'order_number')) {
                $table->string('order_number')->unique()->after('id');
            }

            // Tambahkan data penerima setelah user_id
            if (!Schema::hasColumn('orders', 'recipient_name')) {
                $table->string('recipient_name')->after('user_id');
            }
            if (!Schema::hasColumn('orders', 'phone')) {
                $table->string('phone')->after('recipient_name');
            }
            if (!Schema::hasColumn('orders', 'email')) {
                $table->string('email')->nullable()->after('phone');
            }

            // Alamat lengkap (setelah address)
            if (!Schema::hasColumn('orders', 'district')) {
                $table->string('district')->after('address');
            }
            if (!Schema::hasColumn('orders', 'village')) {
                $table->string('village')->after('district');
            }
            if (!Schema::hasColumn('orders', 'city')) {
                $table->string('city')->after('village');
            }
            if (!Schema::hasColumn('orders', 'postal_code')) {
                $table->string('postal_code')->after('city');
            }

            // Biaya ongkir & total akhir
            if (!Schema::hasColumn('orders', 'shipping_cost')) {
                $table->decimal('shipping_cost', 10, 0)->default(20000)->after('total');
            }
            if (!Schema::hasColumn('orders', 'grand_total')) {
                $table->decimal('grand_total', 12, 0)->after('shipping_cost');
            }

            // Status order
            if (!Schema::hasColumn('orders', 'status')) {
                $table->enum('status', [
                    'pending',
                    'waiting_payment',
                    'paid',
                    'processed',
                    'shipped',
                    'completed',
                    'cancelled'
                ])->default('waiting_payment')->after('grand_total');
            }

            // Status pembayaran
            if (!Schema::hasColumn('orders', 'payment_status')) {
                $table->enum('payment_status', ['pending', 'paid', 'expired'])
                      ->default('pending');
            }

            if (!Schema::hasColumn('orders', 'paid_at')) {
                $table->timestamp('paid_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'order_number',
                'recipient_name',
                'phone',
                'email',
                'district',
                'village',
                'city',
                'postal_code',
                'shipping_cost',
                'grand_total',
                'status',
                'payment_status',
                'paid_at'
            ]);
        });
    }
};
