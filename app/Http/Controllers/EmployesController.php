<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployesController extends Controller
{
    //    
    public function index()
    {
        $employes = DB::table('employes')->get();
        return view('employes', compact('employes'));
    }

    //    
    public function create()
    {
        return view('Ajouter');
    }

    // la méthode qui valider les donnes puis insert dans la table d'un BD 
    public function store(Request $request)
    {
        $request->validate([
            'nom'            => 'required',
            'prenom'         => 'required',
            'salaire'        => 'required',
            'poste'          => 'required',
            'date_embauche'  => 'required',
        ]);

        DB::table('employes')->insert([
            'nom'           => $request->input('nom'),
            'prenom'        => $request->input('prenom'),
            'salaire'       => $request->input('salaire'),
            'poste'         => $request->input('poste'),
            'date_embauche' => $request->input('date_embauche')
        ]);

        return redirect()->route('employes.index');
    }

    // 
    public function show(string $id)
    {
        $employe = DB::table('employes')->where('id', $id)->first();
        return view('Detail', compact('employe'));
    }

    // 
    public function edit(string $id)
    {
        $employe = DB::table('employes')->where('id', $id)->first();
        return view('Edit', compact('employe'));
    }
// 
    public function update(Request $request, string $id)
    {
        DB::table('employes')->where('id', $id)->update([
            'nom'           => $request->input('nom'),
            'prenom'        => $request->input('prenom'),
            'salaire'       => $request->input('salaire'),
            'poste'         => $request->input('poste'),
            'date_embauche' => $request->input('date_embauche')
            ]);

         return redirect()->route('employes.index');
    }

    // 
    public function destroy(string $id)
    {
        DB::table('employes')->where('id', $id)->delete();

        return redirect()->route('employes.index');
    }
}
