<?php

namespace App\Exceptions;

use Exception;

class BookingOverlapException extends Exception
{
    // Optionally, you can set a default message
    protected $message = 'User already has a booking during this time.';

    // Optional: HTTP status code
    public $status = 422;

    public function __construct($message = null)
    {
        parent::__construct($message ?? $this->message);
    }
}