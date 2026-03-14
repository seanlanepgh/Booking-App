<?php

namespace App\Services\Interfaces;

use App\Http\Requests\BookingRequest;
use Illuminate\Http\Request;


interface BookingServiceInterface
{
    public function index(Request $request);

    public function store(BookingRequest $request);
}