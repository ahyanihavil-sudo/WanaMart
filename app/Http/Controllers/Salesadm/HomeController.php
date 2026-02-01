<?php

namespace App\Http\Controllers\Salesadm;

use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function index()
    {
        return view('salesadm.home');
    }
}
