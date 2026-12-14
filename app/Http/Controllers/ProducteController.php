<?php

namespace App\Http\Controllers;

use App\Enums\Plataforma;
use App\Models\Producte;

class ProducteController extends Controller
{
    public function index()
    {
        $productes = Producte::orderBy('nom')->get();
        return view('productes.index',compact('productes'));
    }

    public function plataforma(Plataforma $plataforma)
    {
        $productes = Producte::where('plataforma', $plataforma)->get();
        $count = count($productes);
        return view('productes.plataforma',compact('productes','count','plataforma'));
    }
}
