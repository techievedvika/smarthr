<?php

return [
    [
        'title' => 'Dashboard',
        'icon' => 'ti ti-smart-home',
        'route' => 'dashboard',
        'permission' => null
    ],
    [
        'title' => 'Role',
        'icon' => 'ti ti-user-star',
        'children' => [
            [
                'title' => 'List',
                'route' => 'role',
                'permission' => 'company.roles.view'
            ],
            [
                'title' => 'Permission',
                'route' => 'role_permissions',
                'permission' => 'company.roles.permissions'
            ],
            [
                'title' => 'Management',
                'route' => 'role_management',
                'permission' => 'company.roles.manage'
            ]
        ]
    ],
    [
        'title' => 'Employees',
        'icon' => 'ti ti-users',
        'children' => [
            [
                'title' => 'Employee List',
                'route' => 'employee.list',
                'permission' => 'employees.view_all'
            ],
            [
                'title' => 'Departments',
                'route' => 'employee.department',
                'permission' => 'departments.view'
            ],
            [
                'title' => 'Designations',
                'route' => 'employee.designation',
                'permission' => 'designations.view'
            ]
        ]
    ],
    [
        'title' => 'Settings',
        'icon' => 'ti ti-settings',
        'children' => [
            [
                'title' => 'Company Profile',
                'route' => 'company.settings',
                'permission' => 'company.profile.manage'
            ]
        ]
    ]
];