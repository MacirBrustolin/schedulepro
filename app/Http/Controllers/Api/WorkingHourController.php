<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\WorkingHourResource;
use App\Models\Employee;
use App\Models\WorkingHour;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class WorkingHourController extends Controller
{
    public function index(Request $request, Employee $employee): AnonymousResourceCollection
    {
        abort_unless($employee->company_id === $request->user()->company_id, 404);

        return WorkingHourResource::collection($employee->workingHours()->orderBy('day_of_week')->get());
    }

    public function store(Request $request, Employee $employee): JsonResponse
    {
        abort_unless($employee->company_id === $request->user()->company_id, 404);

        $data = $request->validate([
            'day_of_week' => ['required', 'integer', 'between:0,6'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $hour = $employee->workingHours()->create($data);

        return WorkingHourResource::make($hour)->response()->setStatusCode(201);
    }

    public function update(Request $request, Employee $employee, WorkingHour $workingHour): WorkingHourResource
    {
        abort_unless($employee->company_id === $request->user()->company_id, 404);
        abort_unless($workingHour->employee_id === $employee->id, 404);

        $data = $request->validate([
            'day_of_week' => ['sometimes', 'integer', 'between:0,6'],
            'start_time' => ['sometimes', 'date_format:H:i'],
            'end_time' => ['sometimes', 'date_format:H:i'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $workingHour->update($data);

        return WorkingHourResource::make($workingHour->fresh());
    }

    public function destroy(Request $request, Employee $employee, WorkingHour $workingHour): JsonResponse
    {
        abort_unless($employee->company_id === $request->user()->company_id, 404);
        abort_unless($workingHour->employee_id === $employee->id, 404);
        $workingHour->delete();

        return response()->json(null, 204);
    }
}
