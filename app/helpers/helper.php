<?php

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;


if (!function_exists('encryptPassword')) {
    function encryptPassword($password)
    {
        return Hash::make($password);
    }
}

if (!function_exists('verifyPassword')) {
    function verifyPassword($password, $passwordHash)
    {
        return Hash::check($password, $passwordHash);
    }
}


if (!function_exists('getClientIpAddress')) {
    function getClientIpAddress()
    {
        return Request::ip();
    }
}

if (!function_exists('capitalize')) {
    function capitalize($str)
    {
        return ucfirst($str);
    }
}

if(!function_exists('prints')){
    function prints($p){
        echo "<pre>";
        print_r($p);
        echo "</pre>";
        exit;
    }
}


if (!function_exists('hasPermission')) {
    function hasPermission($permission)
    {
        $permissions = session('permissions', []);

        return in_array($permission, $permissions, true);
    }
}


if (!function_exists('canManageRole')) {

    function canManageRole($managedRoleId, $action)
    {
        $companyId = (int) session('admin')->company_id;
        $managerRoleId = (int) session('admin')->role_id;

        $allowedActions = ['can_create', 'can_edit', 'can_delete', 'can_assign_permissions', 'can_assign_users'];
        if (!in_array($action, $allowedActions, true)) return false;

        return DB::table('role_management')
            ->where('company_id', $companyId)
            ->where('manager_role_id', $managerRoleId)
            ->where('managed_role_id', $managedRoleId)
            ->where($action, 1)
            ->exists();
    }
}
