<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tr_shipments', function (Blueprint $table) {
            $table->id();
            $table->string('shipment_number', 80)->nullable()->unique();
            $table->unsignedBigInteger('item_id')->index();
            $table->unsignedInteger('quantity');
            $table->string('destination', 255);
            $table->string('courier_name', 120)->nullable();
            $table->string('tracking_number', 120)->nullable()->index();
            $table->string('status', 20)->default('created')->index(); // created/picked_up/delivered/failed
            $table->string('note', 255)->nullable();
            $table->timestamps();

            $table->foreign('item_id')->references('id')->on('mt_inventory_items');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tr_shipments');
    }
};
