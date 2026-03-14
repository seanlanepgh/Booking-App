<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookingRequest;
use App\Services\Interfaces\BookingServiceInterface;
use Illuminate\Http\Request;

class BookingController extends Controller
{

    private $bookingService;

    public function __construct(BookingServiceInterface $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    /**
     * Get bookings for a given week (Monday–Sunday)
     * Example: /api/bookings?week=2025-08-05
     */
    public function index(Request $request)
    {
        //return $this->bookingService->index($request);
        $request->validate([
            'week' => 'required|date'
        ]);

        return $this->bookingService->index($request);
    }

    public function store(BookingRequest $request)
    {

        //I dont have middleware on dashboard I could use php session. -->

        $request->merge([
            'user_id' => auth()->id(),
        ]);

        $request->validated();


        return $this->bookingService->store($request);
    }
}
