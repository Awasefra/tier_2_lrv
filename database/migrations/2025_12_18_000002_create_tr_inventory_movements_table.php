<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tr_inventory_movements', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20)->index(); // inbound/reserve/outbound/release
            $table->unsignedBigInteger('item_id')->index();
            $table->unsignedInteger('qty');
            $table->string('reference', 120)->nullable()->index();
            $table->string('note', 255)->nullable();
            $table->timestamps();

            $table->foreign('item_id')->references('id')->on('mt_inventory_items');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tr_inventory_movements');
    }
};
