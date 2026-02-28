<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContractSummaryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'contract_id' => $this->id,
            'total_invoiced' => $this->total_invoiced,
            'total_paid' => $this->total_paid,
            'outstanding_balance' => $this->total_invoiced - $this->total_paid,
            'invoices_count' => $this->invoices()->count(),
            'latest_invoice_date' => $this->latestInvoice->due_date // due_date || paid_at || created_at
        ];
    }
}
