<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CrmController extends Controller
{
    public function tickets()
    {
        return view('admin.crm.tickets.index');
    }
}
