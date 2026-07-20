<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SlotUnavailableException extends Exception
{
    public function __construct(string $message = 'The selected time slot is unavailable.')
    {
        parent::__construct($message);
    }

    public function render(Request $request): JsonResponse
    {
        return response()->json([
            'message' => $this->getMessage(),
            'error' => 'slot_unavailable',
        ], 422);
    }
}
