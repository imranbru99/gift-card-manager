<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0024_supply', function (Blueprint $table) {
            $table->id();
            $table->string('supplier_name');
            $table->string('item_name');
            $table->boolean('preferred')->default(false);
            $table->date('contract_until')->nullable();
            $table->string('warehouse_name');
            $table->text('supply_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0024_supply');
    }
};
