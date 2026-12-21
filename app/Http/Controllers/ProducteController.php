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
        $productes = Producte::where('actiu', true)->with('categoria')->orderBy('nom')->get();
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
        // conversions prèvies
        $request->merge(['sku'=>strtoupper($request->input('sku',''))]);
        $prefix = substr($request->input('plataforma',''),0,3);

        $validated = $request->validate([
            // Seria vàlid fer simplement 'regex:/^[A-Z0-9]{2,7}-\d{4,8}$/'
            'sku'=>['required','unique:productes,sku','max:12',
                'regex:/^'.preg_quote($prefix,'/').'-\d{4,8}$/'],
            'nom'=> 'required|max:100',
            'plataforma'=>['required',Rule::enum(Plataforma::class)],
            'preu_venda' => 'required|numeric|min:0.01',
            'categoria_id'=>'required|exists:categories,id',
        ]);
        Producte::create($validated);
        return redirect()->route('productes.index')->with('success','Producte creat');
    }

    public function show(Producte $producte)
    {
        return view('productes.show', compact('producte'));
    }

    public function edit(Producte $producte)
    {
        $categories = Categoria::all();
        return view('productes.edit', compact('producte','categories'));
    }

    public function update(Producte $producte, Request $request)
    {
        if ($request->header()=='edit'){
            $prefix = substr($request->input('plataforma',''),0,3);
            $numero = (int) substr($producte->sku, -4, 4);

            $request->merge(['sku'=>strtoupper($request->input('sku',$prefix.'-'.$numero))]);
            $validated = $request->validate([
                // Seria vàlid fer simplement 'regex:/^[A-Z0-9]{2,7}-\d{4,8}$/'
                'sku'=>['required','max:12',
                    'regex:/^'.preg_quote($prefix,'/').'-\d{4,8}$/',Rule::unique('productes', 'sku')->ignore($producte->id)],
                'nom'=> 'required|max:100',
                'plataforma'=>['required',Rule::enum(Plataforma::class)],
                'preu_venda' => 'required|numeric|min:0.01',
                'categoria_id'=>'required|exists:categories,id',
            ]);
            $producte->update($validated);
            return redirect()->route('productes.show',$producte)->with('success','Producte actualitzat');
        }else{
            $producte->actiu = false;
            $producte->save();
            return redirect()->route('productes.index',$producte)->with('success','Producte desactivat');
        }
    }

    public function deactivate(Producte $producte)
    {
        return view('productes.deactivate', compact('producte'));
    }

    public function inactius()
    {
        $productes = Producte::where('actiu', false)->with('categoria')->orderBy('nom')->get();
        return view('productes.inactius',compact('productes'));
    }
}
