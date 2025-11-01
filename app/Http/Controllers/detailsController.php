<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\service;

class detailsController extends Controller
{
    public function serviceDetalis($id){
         $service = Service::findOrFail($id);
       

        return view('servicedetails', compact('service'));
    }
}
