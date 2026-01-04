<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('sku')->unique()->nullable()->after('id');
            $table->decimal('discount_price', 12, 2)->nullable()->after('harga');
            $table->integer('weight')->nullable()->comment('Weight in grams')->after('stok');
            $table->enum('status', ['draft', 'active', 'inactive'])->default('active')->after('gambar');
            $table->text('tags')->nullable()->after('status');
            $table->integer('sold_count')->default(0)->after('tags');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['sku', 'discount_price', 'weight', 'status', 'tags', 'sold_count']);
        });
    }
};
