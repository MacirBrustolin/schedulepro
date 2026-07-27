<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Availability\AvailabilityRequest;
use App\Models\Service;
use App\Services\AvailabilityService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;

class AvailabilityController extends Controller
{
    public function __construct(private readonly AvailabilityService $availability) {}

    public function index(AvailabilityRequest $request): JsonResponse
    {
        $data = $request->validated();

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
