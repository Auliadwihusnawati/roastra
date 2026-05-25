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
        Schema::table('orders', function (Blueprint $table) {
            $table->enum('order_type', ['pickup', 'delivery'])->default('pickup')->after('status');
            $table->text('delivery_address')->nullable()->after('order_type');
            $table->decimal('delivery_fee', 12, 2)->default(0)->after('delivery_address');
            $table->foreignId('courier_id')->nullable()->constrained('users')->onDelete('set null')->after('delivery_fee');
            $table->enum('delivery_status', ['menunggu_kurir', 'sedang_diantar', 'terkirim'])->nullable()->after('courier_id');
            $table->timestamp('delivered_at')->nullable()->after('delivery_status');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'pelanggan', 'kurir'])->default('pelanggan')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['courier_id']);
            $table->dropColumn([
                'order_type',
                'delivery_address',
                'delivery_fee',
                'courier_id',
                'delivery_status',
                'delivered_at'
            ]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'pelanggan'])->default('pelanggan')->change();
        });
    }
};
