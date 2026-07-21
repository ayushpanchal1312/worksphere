<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
{
    $userName = "Ayush Panchal";

    return view('dashboard.index', compact('stats')[
        'userName' => $userName
    ]);
}
}
