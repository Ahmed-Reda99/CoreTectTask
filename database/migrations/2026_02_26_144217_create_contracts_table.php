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
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('tenant_id');
            $table->string('unit_name');
            $table->string('customer_name');
            $table->decimal('rent_amount');
            $table->date('start_date');
            $table->date('end_date');
            $table->tinyInteger('status')->comment('App\Enums\ContractStatus: 1:draft 2:active 3:expired 4:terminated');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
