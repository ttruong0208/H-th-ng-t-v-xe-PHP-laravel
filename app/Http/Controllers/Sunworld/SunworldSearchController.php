<?php

namespace App\Http\Controllers\Sunworld;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SunworldSearchController extends Controller
{
    public function index()
    {
        $key = 4; // để active tab Sunworld
        return view('sunworld.sunworld_search', compact('key'));
    }
}

