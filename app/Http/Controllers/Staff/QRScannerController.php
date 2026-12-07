<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;

class QRScannerController extends Controller
{
    public function index()
    {
        return view('staff.scanner.index');
    }
}