<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Term_conController extends Controller
{
    public function term_con()
    {
        return view('term_con'); // यहाँ extra () की जरूरत नहीं है
    }
}
