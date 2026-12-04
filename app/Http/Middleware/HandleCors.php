<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\HandleCors as Middleware;

class HandleCors extends Middleware
{
    protected $allowedOrigins = ['*'];
    protected $allowedHeaders = ['*'];
    protected $allowedMethods = ['*'];
}
