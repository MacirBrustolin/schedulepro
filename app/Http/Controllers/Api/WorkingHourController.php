<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\WorkingHour\StoreWorkingHourRequest;
use App\Http\Requests\WorkingHour\UpdateWorkingHourRequest;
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
        $this->authorize('view', $employee);

        return WorkingHourResource::collection(
            $employee->workingHours()->orderBy('day_of_week')->get()
        );
    }

    public function store(StoreWorkingHourRequest $request, Employee $employee): JsonResponse
    {
        $this->authorize('create', WorkingHour::class);
        $this->authorize('view', $employee);

        $hour = $employee->workingHours()->create($request->validated());

        return WorkingHourResource::make($hour)->response()->setStatusCode(201);
    }

    public function update(UpdateWorkingHourRequest $request, Employee $employee, WorkingHour $workingHour): WorkingHourResource
    {
        abort_unless($workingHour->employee_id === $employee->id, 404);

        $this->authorize('update', $workingHour);

        $workingHour->update($request->validated());

        return WorkingHourResource::make($workingHour->fresh());
    }

    public function destroy(Employee $employee, WorkingHour $workingHour): JsonResponse
    {
        abort_unless($workingHour->employee_id === $employee->id, 404);

        $this->authorize('delete', $workingHour);
        $workingHour->delete();

        return response()->json(null, 204);
    }
}
