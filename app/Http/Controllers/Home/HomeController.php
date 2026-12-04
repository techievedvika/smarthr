<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class HomeController extends Controller{

    public function index()
    {
        return view('home.index');
    }

    public function login()
    {
        return view('home.login');
    }
    
    public function register()
    {
        return view('home.register');
    }

}