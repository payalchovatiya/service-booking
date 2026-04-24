<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\UpdateServiceRequest;
use App\Http\Resources\ServiceResource;
use App\Models\Service;
use Illuminate\Http\JsonResponse;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::query()
            ->when(request('search'), function ($query, $search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when(request('status'), fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(10);

        return ServiceResource::collection($services);
    }

    public function store(StoreServiceRequest $request): JsonResponse
    {
        $service = Service::create(
            $request->validated() + ['status' => $request->validated('status', Service::STATUS_DRAFT)]
        );

        return (new ServiceResource($service))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Service $service): ServiceResource
    {
        return new ServiceResource($service);
    }

    public function update(UpdateServiceRequest $request, Service $service): ServiceResource|JsonResponse
    {
        $data = $request->validated();
        $nextStatus = $data['status'] ?? null;

        if ($nextStatus && $nextStatus !== $service->status && ! $service->canTransitionTo($nextStatus)) {
            return response()->json([
                'message' => "Invalid status transition from {$service->status} to {$nextStatus}.",
            ], 409);
        }

        $service->update($data);

        return new ServiceResource($service);
    }
}
