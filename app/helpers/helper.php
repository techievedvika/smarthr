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


if (!function_exists('canRole')) {
    function canRole(string $action, int $roleId = 0)
    {
        $admin = session('admin');
        return $admin ? app(\App\Services\PermissionService::class)->canManage($admin, $action, $roleId): false;
    }
}

if (!function_exists('canManageRole')) {
    function canManageRole($managedRoleId, $action)
    {
        return canRole($action, (int) $managedRoleId);
    }
}