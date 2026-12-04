<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SuperAdminDashboardController extends Controller{

    public function dashboard()
    {
        return view('modules.super_admin_dashboard');
    }

}