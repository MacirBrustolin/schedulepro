<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InvalidAppointmentStateException extends Exception
{
    public function __construct(string $message = 'Invalid appointment state transition.')
    {
        parent::__construct($message);
    }

    public function render(Request $request): JsonResponse
    {
        return response()->json([
            'message' => $this->getMessage(),
            'error' => 'invalid_appointment_state',
        ], 422);
    }
}
