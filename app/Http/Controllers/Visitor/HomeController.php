<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function index()
    {
        return view('visitor.home');
    }
}