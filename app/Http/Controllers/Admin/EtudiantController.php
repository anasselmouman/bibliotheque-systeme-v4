<?php

namespace App\Http\Controllers\Admin;

use App\Etudiant;
use App\Filier;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EtudiantController extends Controller
{

    public function create(Request $req)
    {
        $code = $req->codeUtil;
        $etudiant = Etudiant::where('codeUtil', $code)->firstOrFail();
        $filiers = Filier::all();
        return view('admin.utilisateurs.etudiants.create', compact('etudiant', 'filiers'));
    }


    public function update(Request $req, $code)
    {
        $req->validate([
            'id_filier' => 'required|exists:filiers,id',
            'active' => 'required|boolean'
        ]);
    
        // $etudiant = Etudiant::where('codeUtil', $code)->firstOrFail();
        // $etudiant->update($req->only('id_filier', 'active'));
        DB::table('etudiants')->where('codeUtil',$code)->update([
            'id_filier'=>$req->id_filier,
            'active'=>$req->active
        ]);
    
        return redirect()->route('utilisateurs.show', $code)->with('success', 'Les informations de l\'étudiant ont été enregistrées avec succès.');

    }

}
