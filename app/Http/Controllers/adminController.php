<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class adminController extends Controller
{
    public function dashboard()
    {
        return view("admin/dashboard");
    }
    public function datamobil()
    {
        return view("admin/datamobil");
    }
   
}
