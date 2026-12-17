<?php

namespace App\Http\Controllers\Admin;

use App\Document;
use App\Domaine;
use App\Theme;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function index(Request $req)
    {
        $query = Document::query();

        if ($req->filled('search')) {
            $search = $req->search;
            $query->where('titre', 'LIKE', "%$search%")
                  ->orWhere('codeDoc', 'LIKE', "%$search%")
                  ->orWhere('auteur', 'LIKE', "%$search%");
        }

        $documents = $query->with('theme.domaine')->paginate(80);
        $domaines = Domaine::all(); 

        return view('admin.documents.index', compact('documents', 'domaines'));
    }

    public function select()
    {
        $domaines = Domaine::all();
        return view('admin.documents.select', compact('domaines'));
    }

    public function show($codeDoc)
    {
        $document = Document::findOrFail($codeDoc);
        return view('admin.documents.show', compact('document'));
    }

    public function create($id)
    {
        $domaine = Domaine::findOrFail($id);
        $themes = $domaine->themes;

        return view('admin.documents.create', compact('domaine', 'themes'));
    }

    public function store(Request $req)
    {
        $req->validate([
            'codeDoc'    => 'required|unique:documents,codeDoc',
            'titre'      => 'required|string|max:255',
            'type'       => 'required|in:livre,rapport,fascicule,autre',
            'id_theme'   => 'nullable|exists:themes,id',
            'id_domaine' => 'required|exists:domaines,id',
            'auteur'     => 'nullable|string|max:255',
            'editeur'    => 'nullable|string|max:255',
            'collection' => 'nullable|string|max:255',
        ]);

        $data = $req->all();
        $data['editeur'] = $data['editeur'] ?? '-';
        $data['collection'] = $data['collection'] ?? '-';

        Document::create($data);

        return redirect()->route('documents.show', $req->codeDoc)->with('success', 'Document ajouté avec succès.');
    }


    public function edit($codeDoc, $domain)
    {
        $document = Document::where('codeDoc', $codeDoc)->firstOrFail();
        $themes = Theme::where('id_domaine', $domain)->get();
        return view('admin.documents.edit', compact('document', 'themes'));
    }


    public function update(Request $req, $codeDoc)
    {
        $document = Document::where('codeDoc', $codeDoc)->firstOrFail();

        $req->validate([
            'titre'      => 'required|string|max:255',
            'type'       => 'required|in:livre,rapport,fascicule,autre',
            'id_theme'   => 'nullable|exists:themes,id',
            'id_domaine' => 'required|exists:domaines,id',
            'auteur'     => 'nullable|string|max:255',
            'editeur'    => 'nullable|string|max:255',
            'collection' => 'nullable|string|max:255',
        ]);

        $data = $req->all();
        $data['editeur'] = $data['editeur'] ?? '-';
        $data['collection'] = $data['collection'] ?? '-';

        $document->update($data);

        return redirect()->route('documents.show', $codeDoc)->with('success', 'Document modifié avec succès.');
    }

    public function destroy($codeDoc)
    {
        $document = Document::where('codeDoc', $codeDoc)->firstOrFail();
        $document->delete();

        return redirect()->route('documents.index')->with('success', 'Document supprimé.');
    }

    public function updateImage(Request $request, $codeDoc)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        try {
            $document = Document::where('codeDoc', $codeDoc)->firstOrFail();

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = $codeDoc . '.jpg';
                
                $path = public_path('images/books');
                if (!file_exists($path)) {
                    mkdir($path, 0777, true);
                }

                $image->move($path, $imageName);

                return redirect()->back()->with('success', 'Image mise à jour avec succès');
            }

            return redirect()->back()->with('error', 'Aucune image n\'a été téléchargée');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de la mise à jour de l\'image: ' . $e->getMessage());
        }
    }
}
