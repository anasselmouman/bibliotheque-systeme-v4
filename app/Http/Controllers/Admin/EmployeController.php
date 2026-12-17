<?php

namespace App\Http\Controllers\Admin;

use App\Departement;
use App\Employe;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeController extends Controller
{

    public function create(Request $req)
    {
        $code = $req->codeUtil;
        $employe = Employe::where('codeUtil', $code)->firstOrFail();
        $departements = Departement::all();
        return view('admin.utilisateurs.employes.create', compact('employe', 'departements'));
    }


    public function update(Request $req, $code)
    {
        $req->validate([
            'doti' => 'required',
            'id_departement' => 'required|exists:departements,id'
        ]);
    
        // $employe = Employe::where('codeUtil', $code)->firstOrFail();
        // $employe->update($req->only('doti', 'id_departement'));
        DB::table('employes')->where('codeUtil', $code)->update([
            'doti'=>$req->doti,
            'id_departement'=>$req->id_departement
        ]);
    
        return redirect()->route('utilisateurs.show', $code)->with('success', "Les informations de l'employé ont été enregistrées avec succès.");

    }


    public function destroy($id)
    {
        //
    }
}
