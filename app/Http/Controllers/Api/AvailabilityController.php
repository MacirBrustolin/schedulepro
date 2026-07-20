<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Services\AvailabilityService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AvailabilityController extends Controller
{
    public function __construct(private readonly AvailabilityService $availability) {}

    public function index(Request $request): JsonResponse
    {
        $data = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'date' => ['required', 'date'],
        ]);

        $service = Service::query()
            ->forCompany($request->user()->company_id)
            ->findOrFail($data['service_id']);

        $slots = $this->availability->slots(
            (int) $data['employee_id'],
            $service,
            Carbon::parse($data['date'])
        );

        return response()->json(['data' => $slots]);
    }
}
