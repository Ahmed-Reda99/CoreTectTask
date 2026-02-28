<?php

namespace App\Http\Controllers;

use App\Dtos\CreateInvoiceDTO;
use App\Dtos\RecordPaymentDTO;
use App\Http\Requests\InvoiceIndexRequest;
use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\StorePaymentRequest;
use App\Http\Resources\ContractSummaryResource;
use App\Http\Resources\InvoiceResource;
use App\Http\Resources\PaymentResource;
use App\Models\Contract;
use App\Models\Invoice;
use App\Services\InvoiceService;


class InvoiceController extends Controller {
    public function __construct(
        private InvoiceService $invoiceService
    ) {}

    public function index(InvoiceIndexRequest $request, Contract $contract)
    {
        // same authorization as store as we only validate it has access to this contract
        $this->authorize('create', [Invoice::class, $contract]);

        $invoices = $this->invoiceService->getAll($request->validated()); // status, due_date filters

        return InvoiceResource::collection($invoices);
    }

    public function store(StoreInvoiceRequest $request, Contract $contract)
    {
        $this->authorize('create', [Invoice::class, $contract]);

        $dto = CreateInvoiceDTO::fromRequest($request, $contract);
        $invoice = $this->invoiceService->createInvoice($dto);

        return InvoiceResource::make($invoice)
            ->response()
            ->setStatusCode(201);
    }

    public function show(Invoice $invoice)
    {
        $this->authorize('view', $invoice);

        return new InvoiceResource($invoice);
    }

    public function recordPayment(StorePaymentRequest $request, Invoice $invoice)
    {
        $this->authorize('recordPayment', $invoice);

        $dto = RecordPaymentDTO::fromRequest($request, $invoice);
        $payment = $this->invoiceService->recordPayment($dto, $invoice);

        return PaymentResource::make($payment)
            ->response()
            ->setStatusCode(201);
    }

    public function financialSummary(Contract $contract)
    {
        return new ContractSummaryResource($contract);
    }
}

