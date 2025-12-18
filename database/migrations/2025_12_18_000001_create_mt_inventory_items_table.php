<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mt_inventory_items', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('sku', 80)->nullable()->index();
            $table->string('type', 40)->index(); // modem/splitter/...
            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('reserved')->default(0);
            $table->unsignedBigInteger('warehouse_id')->nullable()->index(); // optional
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mt_inventory_items');
    }
};
