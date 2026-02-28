<?php

use App\Models\Contract;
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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();

            $table->foreignIdFor(Contract::class)->constrained()->cascadeOnDelete();
            $table->string('invoice_number')->nullable(); // auto-generated
            $table->decimal('subtotal');
            $table->decimal('tax_amount')->nullable();
            $table->decimal('total')->nullable();
            $table->tinyInteger('status')
                ->default(App\Enums\InvoiceStatus::pending->value)
                ->comment('App\Enums\InvoiceStatus: 1:pending 2:paid 3:partially_paid 4:overdue 5:cancelled');
            $table->date('due_date');
            $table->timestamp('paid_at')->nullable();
            $table->unsignedBigInteger('tenant_id');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
