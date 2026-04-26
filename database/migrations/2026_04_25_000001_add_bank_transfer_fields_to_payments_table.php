<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('transaction_id')->nullable()->change();
            $table->string('receipt_image')->nullable()->after('transaction_id');
            $table->string('customer_name')->nullable()->after('receipt_image');
            $table->string('customer_phone')->nullable()->after('customer_name');
            $table->text('customer_address')->nullable()->after('customer_phone');
            $table->text('notes')->nullable()->after('customer_address');
            $table->json('cart_items')->nullable()->after('notes');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $cols = ['receipt_image', 'customer_name', 'customer_phone', 'customer_address', 'notes', 'cart_items'];
            $existing = array_filter($cols, fn($c) => Schema::hasColumn('payments', $c));
            if (!empty($existing)) {
                $table->dropColumn(array_values($existing));
            }
            if (Schema::hasColumn('payments', 'transaction_id')) {
                $table->string('transaction_id')->nullable()->change();
            }
        });
    }
};
