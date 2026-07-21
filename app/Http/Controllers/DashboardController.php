<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
{
    $userName = "Ayush Panchal";

    $stats = [
            'employees' => 125,
            'departments' => 8,
            'projects' => 18,
            'attendance' => 96,
        ];
    
    $employees = [
        [
            'name' => 'Ayush Panchal',
            'department' => 'Development',
            'status' => 'Active'
        ],

        [
            'name' => 'Rahul Patel',
            'department' => 'HR',
            'status' => 'Active'
        ],

        [
            'name' => 'Neha Shah',
            'department' => 'Sales',
            'status' => 'Inactive'
        ],

        [
            'name' => 'Dhruv Mehta',
            'department' => 'Accounts',
            'status' => 'Active'
        ],
    ];

    return view('dashboard.index', compact('stats', 'userName' , 'employees'));
}
}
