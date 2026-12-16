<?php

namespace App\Http\Controllers;

use App\Enums\Plataforma;
use App\Models\Categoria;
use App\Models\Producte;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProducteController extends Controller
{
    public function index()
    {
        $productes = Producte::with('categoria')->orderBy('nom')->get();
        return view('productes.index',compact('productes'));
    }

    public function plataforma(Plataforma $plataforma)
    {
        $productes = Producte::where('plataforma', $plataforma)->with('categoria')->get();
        $count = count($productes);
        return view('productes.plataforma',compact('productes','count','plataforma'));
    }

    public function create(){
        return view('productes.create',[
            'plataformes'=>Plataforma::cases(),
            'categories'=>Categoria::all()
        ]);
    }

    public function store(Request $request){
        $validated = $request->validate([
            'sku'=>'required|max:12|unique:productes,sku|regex:/^[A-Z]+-[0-9]{4}$/',
            'nom'=>'required|max:100',
            'plataforma'=> ['required', Rule::enum(Plataforma::class)],
            'preu_venda'=> 'required|numeric|min:0|max:999999',
            'categoria_id'=>'exists:categories,id'
        ]);
        Producte::create($validated);
        return redirect()->route('productes.index')
            ->with('success', 'Producte creat');
    }
}
