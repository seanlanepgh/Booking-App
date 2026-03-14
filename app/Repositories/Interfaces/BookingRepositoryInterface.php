<?php


namespace App\Repositories\Interfaces;

use App\Http\Requests\BookingRequest;
use Illuminate\Http\Request;

/** Interface for the BookingRepository 
 */
interface BookingRepositoryInterface
{
    public function index(Request $request);

    public function store(BookingRequest $request);
}