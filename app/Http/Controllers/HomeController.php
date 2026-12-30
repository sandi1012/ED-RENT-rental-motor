<?php

namespace App\Http\Controllers;

use App\Models\Motorcycle;

class HomeController extends Controller
{
    public function index()
    {
        $motorcycles = Motorcycle::where('status', 'active')->get();

        return view('home', compact('motorcycles'));
    }
}