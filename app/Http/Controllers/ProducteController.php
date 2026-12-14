<?php

namespace App\Http\Controllers;

use App\Models\Producte;
use Illuminate\Http\Request;

class ProducteController extends Controller
{
    public function index()
    {
        $productes = Producte::orderBy('nom')->get();
        return view('productes.index',compact('productes'));
    }
}
