<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\User;
use App\Models\Plan;

class IndexController extends Controller
{
    public function index()
    {
       $services = Service::all();
    $plans = Plan::all(); // 👈 Yaha call karo
    return view('index', compact('services', 'plans'));
    }
     
     public function userShow(){
       $users = User::all();
       return view('profile');
     }

}
