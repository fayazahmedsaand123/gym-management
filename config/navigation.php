<?php

return [
    [
        'section' => 'Main',
        'items' => [
            [
                'label' => 'Dashboard',
                'icon' => 'bi-grid-1x2',
                'route' => 'dashboard',
                'active' => 'dashboard',
                'permission' => 'dashboard.view',
            ],
        ],
    ],
    [
        'section' => 'People',
        'items' => [
            [
                'label' => 'Members',
                'icon' => 'bi-people',
                'route' => 'members.index',
                'active' => 'members.*',
                'permission' => 'members.view',
                'children' => [
                    ['label' => 'All Members', 'route' => 'members.index'],
                    ['label' => 'Add Member', 'route' => 'members.create'],
                    ['label' => 'Membership Plans', 'route' => 'membership-plans.index'],
                    ['label' => 'Member Attendance', 'route' => 'attendance.members'],
                ],
            ],
            [
                'label' => 'Trainers',
                'icon' => 'bi-person-badge',
                'route' => 'trainers.index',
                'active' => 'trainers.*',
                'permission' => 'trainers.view',
            ],
            [
                'label' => 'Staff',
                'icon' => 'bi-person-vcard',
                'route' => 'staff.index',
                'active' => 'staff.*',
                'permission' => 'staff.view',
            ],
        ],
    ],
    [
        'section' => 'Fitness',
        'items' => [
            [
                'label' => 'Training Packages',
                'icon' => 'bi-box-seam',
                'route' => 'training-packages.index',
                'active' => 'training-packages.*',
                'permission' => 'training_packages.view',
            ],
            [
                'label' => 'Gym Classes',
                'icon' => 'bi-calendar2-week',
                'route' => 'classes.index',
                'active' => 'classes.*',
                'permission' => 'classes.view',
                'children' => [
                    ['label' => 'Class Schedule', 'route' => 'classes.schedule'],
                    ['label' => 'Class Bookings', 'route' => 'bookings.index'],
                ],
            ],
            [
                'label' => 'Attendance',
                'icon' => 'bi-clipboard-check',
                'route' => 'attendance.index',
                'active' => 'attendance.*',
                'permission' => 'attendance.view',
            ],
            [
                'label' => 'Diet Plans',
                'icon' => 'bi-egg-fried',
                'route' => 'diet-plans.index',
                'active' => 'diet-plans.*',
                'permission' => 'diet_plans.view',
            ],
            [
                'label' => 'Body Measurements',
                'icon' => 'bi-activity',
                'route' => 'measurements.index',
                'active' => 'measurements.*',
                'permission' => 'measurements.view',
            ],
        ],
    ],
    [
        'section' => 'Finance',
        'items' => [
            [
                'label' => 'Payments',
                'icon' => 'bi-credit-card',
                'route' => 'payments.index',
                'active' => 'payments.*',
                'permission' => 'payments.view',
                'children' => [
                    ['label' => 'Payment List', 'route' => 'payments.index'],
                    ['label' => 'Add Payment', 'route' => 'payments.create'],
                    ['label' => 'Payment Reports', 'route' => 'payments.reports'],
                ],
            ],
            [
                'label' => 'Expenses',
                'icon' => 'bi-receipt',
                'route' => 'expenses.index',
                'active' => 'expenses.*',
                'permission' => 'expenses.view',
            ],
        ],
    ],
    [
        'section' => 'Operations',
        'items' => [
            [
                'label' => 'Equipment',
                'icon' => 'bi-tools',
                'route' => 'equipment.index',
                'active' => 'equipment.*',
                'permission' => 'equipment.view',
                'children' => [
                    ['label' => 'Equipment List', 'route' => 'equipment.index'],
                    ['label' => 'Maintenance', 'route' => 'equipment.maintenance'],
                ],
            ],
            [
                'label' => 'Lockers',
                'icon' => 'bi-lock',
                'route' => 'lockers.index',
                'active' => 'lockers.*',
                'permission' => 'lockers.view',
            ],
        ],
    ],
    [
        'section' => 'Insights',
        'items' => [
            [
                'label' => 'Reports',
                'icon' => 'bi-bar-chart',
                'route' => 'reports.revenue',
                'active' => 'reports.*',
                'permission' => 'reports.view',
                'children' => [
                    ['label' => 'Revenue Report', 'route' => 'reports.revenue'],
                    ['label' => 'Member Report', 'route' => 'reports.members'],
                    ['label' => 'Attendance Report', 'route' => 'reports.attendance'],
                    ['label' => 'Expense Report', 'route' => 'reports.expenses'],
                ],
            ],
        ],
    ],
    [
        'section' => 'System',
        'items' => [
            [
                'label' => 'User Accounts',
                'icon' => 'bi-shield-check',
                'route' => 'users.index',
                'active' => 'users.*',
                'permission' => 'users.view',
            ],
            [
                'label' => 'Settings',
                'icon' => 'bi-gear',
                'route' => 'settings.index',
                'active' => 'settings.*',
                'permission' => 'settings.view',
            ],
        ],
    ],
];
