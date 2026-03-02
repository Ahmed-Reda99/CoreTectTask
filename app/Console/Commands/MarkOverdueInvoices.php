<?php

namespace App\Console\Commands;

use App\Enums\InvoiceStatus;
use App\Models\Invoice;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class MarkOverdueInvoices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'invoices:mark-overdue';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'An Artisan command that marks overdue invoices (where due_date < today and status is still pending)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $overdueInvoices = Invoice::where('status', InvoiceStatus::pending->value)
                        ->whereDate('due_date', '<', today());

        $count = $overdueInvoices->count();

        if ($count == 0) {
            $this->info('No overdue invoices found.');
            return 0;
        }

        $overdueInvoices->update(['status' => InvoiceStatus::overdue->value]);

        $this->info("{$count} invoices marked as overdue.");

        return 0;
    }
}
