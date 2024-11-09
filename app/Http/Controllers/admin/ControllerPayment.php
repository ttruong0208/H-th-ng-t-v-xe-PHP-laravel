<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ControllerPayment extends Controller
{
    //
    public function index()
    {
        return view('admin.booking2.index');
    }
}