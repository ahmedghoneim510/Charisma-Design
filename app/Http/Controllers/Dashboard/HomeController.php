<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function index()
    {


        // Pass both datasets to the view
        return view('dashboard.index');
    }
}
