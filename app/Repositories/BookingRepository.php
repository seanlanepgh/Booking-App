<?php

namespace App\Repositories;

use App\Http\Requests\BookingRequest;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Repositories\Interfaces\BookingRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BookingRepository implements BookingRepositoryInterface
{

    public function index(Request $request)
    {
        $date = Carbon::parse($request->week);

        //Need to be careful with timezones and forgot that I need to copy or else carbon duplicates the date
        //dd($startOfWeek, $endOfWeek, Booking::all()->pluck('start_time', 'end_time'));

        $startOfWeek = $date->copy()->startOfWeek(Carbon::MONDAY)->setTimezone('UTC');

        $endOfWeek = $date->copy()->endOfWeek(Carbon::SUNDAY)->setTimezone('UTC');


        $bookings = Booking::where('start_time', '<=', $endOfWeek)
            ->where('end_time', '>=', $startOfWeek)
            ->where('user_id', auth()->id())
            ->with('client', 'user')
            ->get();

        return BookingResource::collection($bookings)->toArray(request());
    }

    public function store(BookingRequest $request)
    {

        $data = $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'user_id' => 'required|exists:users,id',
            'client_id' => 'required|exists:clients,id',
        ]);

        // Check overlapping bookings for the same user
        $overlap = Booking::where('user_id', $data['user_id'])
            ->where(function ($query) use ($data) {
                $query->whereBetween('start_time', [$data['start_time'], $data['end_time']])
                    ->orWhereBetween('end_time', [$data['start_time'], $data['end_time']])
                    ->orWhere(function ($q) use ($data) {
                        $q->where('start_time', '<=', $data['start_time'])
                            ->where('end_time', '>=', $data['end_time']);
                    });
            })
            ->exists();

        if ($overlap) {
            throw new \App\Exceptions\BookingOverlapException('User already has a booking during this time.');
        }

        $booking = Booking::create($data);

        return response()->json($booking, 201);
    }
}
