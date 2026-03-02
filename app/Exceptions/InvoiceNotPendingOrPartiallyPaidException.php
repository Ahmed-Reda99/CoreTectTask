<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InvoiceNotPendingOrPartiallyPaidException extends Exception
{
    public function render(Request $request): JsonResponse
    {
        return response()->json([
            'message' => "A user can only record payments on invoices with pending || partially_paid status",
        ], 400);
    }
}
