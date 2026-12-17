<?php

namespace App\Http\Controllers\Admin;

use App\Departement;
use App\Employe;
use App\Etudiant;
use App\Filier;
use App\Http\Controllers\Controller;
use App\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UtilisateurController extends Controller
{

    public function index(Request $req)
    {
        $util = DB::table('utilisateurs');
    
        if ($req->cin) {
            $util->where('cin', 'like', '%' . $req->cin . '%')
                 ->orwhere('codeUtil', 'like', '%' . $req->cin . '%')
                 ->orWhere(function($query) use ($req) {
                     $query->whereRaw("CONCAT(nom, ' ', prenom) like ?", ['%' . $req->cin . '%'])
                           ->orWhereRaw("CONCAT(prenom, ' ', nom) like ?", ['%' . $req->cin . '%']);
                 });
        }
    
        if ($req->type) {
            $util->where('type', $req->type);
        }
    
        $utilisateurs = $util->paginate(110);
    
        return view('admin.utilisateurs.index', compact('utilisateurs'));
    }
    

    public function create()
    {
        return view('admin.utilisateurs.create');
    }

    public function store(Request $req)
    {
        // dd($req);
        $req->validate([
            'codeUtil' => 'required|unique:utilisateurs,codeUtil',
            'cin' => 'required|regex:/^[A-Z]{2}[0-9]{6,}$/',
            'nom' => 'required',
            'prenom' => 'required',
            'tel' => 'required|string|max:20',
            'type' => 'required|in:admin,employe,etudiant',
            'pass' => 'required|min:4',
        ]);
    // dd($req);
        DB::table('utilisateurs')->insert([
            'codeUtil' => $req->codeUtil,
            'cin' => $req->cin,
            'nom' => $req->nom,
            'prenom' => $req->prenom,
            'tel' => $req->tel,
            'type' => $req->type,
            'pass' => Hash::make($req->pass),
        ]);
    
        if ($req->type === 'employe') {
            return redirect()->route('employes.create', ['codeUtil' => $req->codeUtil]);
        } elseif ($req->type === 'etudiant') {
            return redirect()->route('etudiants.create', ['codeUtil' => $req->codeUtil]);
        } else {
            return redirect()->route('utilisateurs.index')->with('success', 'Utilisateur administrateur ajouté.');
        }
    }
    

    

    public function show($code)
    {
        $utilisateur = Utilisateur::findOrFail($code);
    
        $details = null;
    
        if ($utilisateur->type === 'employe') {
            $details = Employe::where('codeUtil', $code)->first();
        } elseif ($utilisateur->type === 'etudiant') {
            $details = Etudiant::where('codeUtil', $code)->first();
        }
    
        return view('admin.utilisateurs.show', compact('utilisateur', 'details'));
    }

    public function edit($code)
    {
        $utilisateur = Utilisateur::with(['etudiant', 'employe'])->findOrFail($code);
    
        $filiers = Filier::all();
        $departements = Departement::all();
    
        return view('admin.utilisateurs.edit', compact('utilisateur', 'filiers', 'departements'));
    }
    
    public function update(Request $req, $code)
    {
        $utilisateur = Utilisateur::findOrFail($code);
        $req->validate([
            'cin' => 'required|regex:/^[A-Z]{2}[0-9]{6,}$/',
            'nom' => 'required',
            'prenom' => 'required',
            'tel' => 'required|string|max:20',
        ]);
        
        $utilisateur->update([
            'cin' => $req->cin,
            'nom' => $req->nom,
            'prenom' => $req->prenom,
            'tel' => $req->tel,
        ]);
    
        if ($utilisateur->type === 'etudiant') {
            $req->validate([
                'id_filier' => 'required|exists:filiers,id',
                'active' => 'required|boolean'
            ]);
    
            Etudiant::where('codeUtil', $code)->update([
                'id_filier' => $req->id_filier,
                'active' => $req->active
            ]);
        }
    
        if ($utilisateur->type === 'employe') {
            $req->validate([
                'doti' => 'required',
                'id_departement' => 'required|exists:departements,id'
            ]);
    
            Employe::where('codeUtil', $code)->update([
                'doti' => $req->doti,
                'id_departement' => $req->id_departement
            ]);
        }
    
        return redirect()->route('utilisateurs.show', $code)->with('success', 'Utilisateur modifié.');
    }
    
    public function destroy($code)
    {
        Utilisateur::destroy($code);
        return redirect()->route('utilisateurs.index')->with('success', 'Utilisateur supprimé.');
    }
}
