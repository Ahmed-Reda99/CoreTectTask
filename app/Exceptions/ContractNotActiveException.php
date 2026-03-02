<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContractNotActiveException extends Exception
{
    public function render(Request $request): JsonResponse
    {
        return response()->json([
            'message' => "An invoice cannot be created for a non-active contract",
        ], 400);
    }
}
