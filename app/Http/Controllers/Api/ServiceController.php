<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Service\StoreServiceRequest;
use App\Http\Requests\Service\UpdateServiceRequest;
use App\Http\Resources\ServiceResource;
use App\Models\Service;
use App\Services\ServiceCatalogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ServiceController extends Controller
{
    public function __construct(private readonly ServiceCatalogService $services) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Service::class);

        return ServiceResource::collection($this->services->list($request->user()->company_id));
    }

    public function store(StoreServiceRequest $request): JsonResponse
    {
        $this->authorize('create', Service::class);

        $service = $this->services->store($request->user()->company_id, $request->validated());

        return ServiceResource::make($service)->response()->setStatusCode(201);
    }

    public function show(Request $request, Service $service): ServiceResource
    {
        $this->authorize('view', $service);

        return ServiceResource::make($this->services->find($request->user()->company_id, $service->id));
    }

    public function update(UpdateServiceRequest $request, Service $service): ServiceResource
    {
        $this->authorize('update', $service);

        return ServiceResource::make($this->services->update($service, $request->validated()));
    }

    public function destroy(Service $service): JsonResponse
    {
        $this->authorize('delete', $service);
        $this->services->delete($service);

        return response()->json(null, 204);
    }
}
