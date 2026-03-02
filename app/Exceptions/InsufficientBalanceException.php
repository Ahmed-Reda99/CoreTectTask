<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InsufficientBalanceException extends Exception
{
    public function render(Request $request): JsonResponse
    {
        return response()->json([
            'message' => "A payment cannot exceed the remaining balance of an invoice",
        ], 400);
    }
}
