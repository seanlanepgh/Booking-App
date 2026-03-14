<?php

namespace App\Services;

use App\Http\Requests\BookingRequest;
use App\Repositories\Interfaces\BookingRepositoryInterface;
use Illuminate\Http\Request;


class BookingService implements Interfaces\BookingServiceInterface
{
    private $bookingRepository;

    /** Use object compostion to inject the AuthRepository class throught the interface*/
    public function __construct(BookingRepositoryInterface $bookingRepository)
    {
        $this->bookingRepository = $bookingRepository;
    }

    public function index(Request $request)
    {
        $bookings = $this->bookingRepository->index($request);
        return response()->json($bookings);
    }

    public function store(BookingRequest $request)
    {

        try {
            $booking = $this->bookingRepository->store($request);
            return response()->json(['message' => 'Stored Booking successfully.', 'booking' => $booking], 201);
        } catch (\App\Exceptions\BookingOverlapException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }
}