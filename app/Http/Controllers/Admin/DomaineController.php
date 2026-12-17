<?php

namespace App\Http\Controllers\Admin;

use App\Document;
use App\Domaine;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DomaineController extends Controller
{
    public function index(Request $request, $id)
    {
        $domaine = Domaine::findOrFail($id);
    
        $query = Document::where('id_domaine', $id);
        
    
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('titre', 'LIKE', "%$search%")
                  ->orWhere('codeDoc', 'LIKE', "%$search%");
            });
        }
    
        if ($request->filled('theme_id')) {
            $query->where('id_theme', $request->theme_id);
        }
        
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        
    
        $documents = $query->paginate(80);
    
        return view('admin.documents.domaine.index', compact('domaine', 'documents'));
    }
    
}
