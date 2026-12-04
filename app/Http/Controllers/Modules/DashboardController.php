<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $admin = session('admin');
        $companyId = $admin->company_id;
        $stats = [];

        if ($admin->is_platform && hasPermission('platform.companies.view')) {
            $stats['companies'] = DB::table('companies')->count();
        }

        if ($companyId !== null) {
            if (hasPermission('employees.view_all')) {
                $stats['employees'] = DB::table('employees')
                    ->where('company_id', $companyId)
                    ->where('status_id', '!=', 3)->count();
            }

            if (hasPermission('departments.view')) {
                $stats['departments'] = DB::table('departments')
                    ->where('company_id', $companyId)
                    ->where('status_id', 1)->count();
            }

            if (hasPermission('designations.view')) {
                $stats['designations'] = DB::table('designations')
                    ->where('company_id', $companyId)
                    ->where('status_id', 1)->count();
            }
        }

        return view('modules.dashboard', compact('admin', 'stats'));
    }
}