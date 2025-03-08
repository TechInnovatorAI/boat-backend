<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\ConsentText;

class ConsentNoAuthController extends Controller
{
    public function __construct()
    {
    }

    public function index()
    {
        $terms = ConsentText::all();
        //        $terms = ConsentText::orderby('text', 'asc')->paginate(1);
        return view('public.terms', ["terms" => $terms]);
    }
}