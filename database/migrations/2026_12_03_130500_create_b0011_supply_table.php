<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0011_supply', function (Blueprint $table) {
            $table->id();
            $table->string('supplier_name');
            $table->string('item_name');
            $table->unsignedInteger('lead_days')->default(0);
            $table->date('next_delivery')->nullable();
            $table->date('contract_until')->nullable();
            $table->text('supply_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0011_supply');
    }
};
