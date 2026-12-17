<?php

namespace App\Http\Controllers\Admin;

use App\Exemplaire;
use App\Document;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ExemplaireController extends Controller
{

    public function store(Request $request, $codeDoc)
    {
        $request->validate([
            'inv' => 'required|integer|unique:exemplaires,inv',
        ]);

        Exemplaire::create([
            'inv' => $request->inv,
            'codeDoc' => $codeDoc,
            'disponible' => true,
        ]);

        return redirect()->route('documents.show', $codeDoc)->with('success', 'Exemplaire ajouté avec succès.');
    }


    public function destroy($inv)
    {
        $exemplaire = Exemplaire::findOrFail($inv);
        $codeDoc = $exemplaire->codeDoc;
        $exemplaire->delete();

        return redirect()->route('documents.show', $codeDoc)->with('success', 'Exemplaire supprimé avec succès.');
    }
}
