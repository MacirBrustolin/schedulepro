<?php

namespace App\Http\Controllers\Api;

use App\DTO\CreateAppointmentData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Appointment\CancelAppointmentRequest;
use App\Http\Requests\Appointment\StoreAppointmentRequest;
use App\Http\Resources\AppointmentResource;
use App\Models\Appointment;
use App\Services\AppointmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AppointmentController extends Controller
{
    public function __construct(private readonly AppointmentService $appointments) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Appointment::class);

        return AppointmentResource::collection(
            $this->appointments->list($request->user()->company_id)
        );
    }

    public function store(StoreAppointmentRequest $request): JsonResponse
    {
        $this->authorize('create', Appointment::class);

        $appointment = $this->appointments->store(
            $request->user()->company_id,
            CreateAppointmentData::from($request->validated())
        );

        return AppointmentResource::make($appointment)->response()->setStatusCode(201);
    }

    public function show(Request $request, Appointment $appointment): AppointmentResource
    {
        $this->authorize('view', $appointment);

        return AppointmentResource::make(
            $this->appointments->find($request->user()->company_id, $appointment->id)
        );
    }

    public function confirm(Appointment $appointment): AppointmentResource
    {
        $this->authorize('update', $appointment);

        return AppointmentResource::make($this->appointments->confirm($appointment));
    }

    public function cancel(CancelAppointmentRequest $request, Appointment $appointment): AppointmentResource
    {
        $this->authorize('update', $appointment);

        return AppointmentResource::make(
            $this->appointments->cancel($appointment, $request->validated('cancellation_reason'))
        );
    }

    public function complete(Appointment $appointment): AppointmentResource
    {
        $this->authorize('update', $appointment);

        return AppointmentResource::make($this->appointments->complete($appointment));
    }

    public function destroy(Appointment $appointment): JsonResponse
    {
        $this->authorize('delete', $appointment);
        $this->appointments->delete($appointment);

        return response()->json(null, 204);
    }
}
