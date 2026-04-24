<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingRequest;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\JsonResponse;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('service')
            ->latest()
            ->paginate(10);

        return BookingResource::collection($bookings);
    }

    public function store(StoreBookingRequest $request): BookingResource|JsonResponse
    {
        $service = Service::findOrFail($request->validated('service_id'));
        if ($service->status !== Service::STATUS_PUBLISHED) {
            return response()->json([
                'message' => 'Bookings can only be created for published services.',
            ], 409);
        }

        $booking = Booking::create(
            $request->validated() + ['status' => Booking::STATUS_PENDING]
        );
        $booking->load('service');

        return (new BookingResource($booking))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Booking $booking): BookingResource
    {
        $booking->load('service');
        return new BookingResource($booking);
    }

    public function update(UpdateBookingRequest $request, Booking $booking): BookingResource|JsonResponse
    {
        $nextStatus = $request->validated('status');
        if (! $booking->canTransitionTo($nextStatus)) {
            return response()->json([
                'message' => "Invalid booking transition from {$booking->status} to {$nextStatus}.",
            ], 409);
        }

        $booking->update(['status' => $nextStatus]);
        $booking->load('service');

        return new BookingResource($booking);
    }
}
