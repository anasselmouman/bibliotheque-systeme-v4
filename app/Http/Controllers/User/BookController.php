<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Document;
use App\Exemplaire;
use App\Reserve;
use App\Domaine;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Document::withCount(['exemplaires as available_count' => function ($q) {
            $q->where('disponible', true);
        }]);
    
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('titre', 'like', "%{$search}%")
                  ->orWhere('auteur', 'like', "%{$search}%");
            });
        }
    
        $documents = $query->paginate(20);
        $utilisateur = Auth::user();
        $reservedCodes = Reserve::where('codeUtil', $utilisateur->codeUtil)
                                ->where(function($q) {
                                    $q->where('etat', 'reserve')
                                      ->orWhere('etat', 'emprunte');
                                })
                                ->pluck('codeDoc'); 
    
        return view('users.books.index', [
            'documents' => $documents,
            'reservedCodes' => $reservedCodes,
        ]);
    }

    public function loadMore(Request $request)
    {
        $query = Document::withCount(['exemplaires as available_count' => function ($q) {
            $q->where('disponible', true);
        }]);
    
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('titre', 'like', "%{$search}%")
                  ->orWhere('auteur', 'like', "%{$search}%");
            });
        }
    
        $documents = $query->paginate(20, ['*'], 'page', $request->page);
        $utilisateur = Auth::user();
        $reservedCodes = Reserve::where('codeUtil', $utilisateur->codeUtil)
                                ->where('etat', 'reserve')
                                ->orwhere('etat', 'emprunte')
                                ->pluck('codeDoc');

        $html = '';
        foreach ($documents as $document) {
            $imagePath = 'images/' . $document->codeDoc . '.jpg';
            $defaultImage = 'images/livreDefault.png';
            $imageUrl = file_exists(public_path($imagePath)) ? asset($imagePath) : asset($defaultImage);
            
            $userHasReserved = $reservedCodes->contains($document->codeDoc);
            
            $html .= view('users.books.partials.book-card', [
                'document' => $document,
                'imageUrl' => $imageUrl,
                'defaultImage' => $defaultImage,
                'userHasReserved' => $userHasReserved
            ])->render();
        }

        return response()->json([
            'html' => $html,
            'hasMore' => $documents->hasMorePages()
        ]);
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        
        $documents = Document::where('titre', 'like', "%{$query}%")
            ->orWhere('auteur', 'like', "%{$query}%")
            ->orWhere('codeDoc', 'like', "%{$query}%")
            ->withCount(['exemplaires as available_count' => function ($q) {
                $q->where('disponible', true);
            }])
            ->paginate(12);

        $utilisateur = Auth::user();
        $reservedCodes = Reserve::where('codeUtil', $utilisateur->codeUtil)
                                ->where('etat', 'reserve')
                                ->orwhere('etat', 'emprunte')
                                ->pluck('codeDoc');

        return view('users.books.search', [
            'documents' => $documents,
            'searchQuery' => $query,
            'reservedCodes' => $reservedCodes
        ]);
    }

    public function reserve($codeDoc)
    {
        try {
            DB::beginTransaction();
    
            $document = Document::findOrFail($codeDoc);
            $util = Auth::user();
    
            $hasAvailableExemplaire = Exemplaire::where('codeDoc', $codeDoc)
                ->where('disponible', true)
                ->exists();
    
            if (!$hasAvailableExemplaire) {
                return redirect()->back()->with('error', 'Désolé, aucun exemplaire disponible pour ce document.');
            }
    
            $reserve = new Reserve();
            $reserve->codeDoc = $codeDoc;
            $reserve->codeUtil = $util->codeUtil;
            $reserve->etat = 'reserve';
            $reserve->save();
    
            DB::commit();
            return redirect()->back()->with('success', 'Le document a été réservé avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Une erreur est survenue lors de la réservation.');
        }
    }

    public function reservations(Request $request)
    {
        $util = Auth::user();
        $tab = $request->query('tab', 'attente');

        $query = Reserve::where('codeUtil', $util->codeUtil)
            ->with('document');

        switch ($tab) {
            case 'attente':
                $reservations = $query->where('etat', 'reserve')->paginate(50);
                break;
            case 'empruntes':
                $reservations = $query->where('etat', 'emprunte')->paginate(50);
                break;
            case 'historique':
                $reservations = $query->whereIn('etat', ['retourne', 'rejete'])->paginate(50);
                break;
            default:
                $reservations = $query->where('etat', 'reserve')->paginate(50);
        }

        return view('users.reservations.index', compact('reservations', 'tab'));
    }

    public function cancel($codeDoc)
    {
        $util = Auth::user();


        $reservation = Reserve::where('codeDoc', $codeDoc)
        ->where('codeUtil', $util->codeUtil)
        ->where('etat', 'reserve')
        ->delete();

        return redirect()->route('user.reservations')
            ->with('success', 'Votre réservation a bien été annulée.');
    }

    public function selectDomaines()
    {
        $domaines = Domaine::all();
        return view('users.selectDm', compact('domaines'));
    }

    public function booksByDomaine($domaineId, Request $request)
    {
        $domaine = Domaine::findOrFail($domaineId);
        
        $query = $domaine->documents()
            ->withCount(['exemplaires as available_count' => function ($q) {
                $q->where('disponible', true);
            }]);

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('theme')) {
            $query->where('id_theme', $request->theme);
        }

        $books = $query->paginate(20);
        
        $utilisateur = Auth::user();
        $reservedCodes = Reserve::where('codeUtil', $utilisateur->codeUtil)
            ->where(function($query) {
                $query->where('etat', 'reserve')
                      ->orWhere('etat', 'emprunte');
            })
            ->pluck('codeDoc');

        $themes = $domaine->themes;

        if ($request->ajax()) {
            $html = '';
            foreach ($books as $book) {
                $imagePath = 'images/books/' . $book->codeDoc . '.jpg';
                $defaultImage = 'images/livreDefault.png';
                $imageUrl = file_exists(public_path($imagePath)) ? asset($imagePath) : asset($defaultImage);
                
                $userHasReserved = $reservedCodes->contains($book->codeDoc);
                
                $html .= view('users.books.partials.book-card', [
                    'document' => $book,
                    'imageUrl' => $imageUrl,
                    'defaultImage' => $defaultImage,
                    'userHasReserved' => $userHasReserved
                ])->render();
            }

            return response()->json([
                'html' => $html,
                'hasMore' => $books->hasMorePages(),
                'isEmpty' => $books->isEmpty()
            ]);
        }

        return view('users.books.domaine', compact('books', 'domaine', 'reservedCodes', 'themes'));
    }

    public function loadMoreDomaine(Request $request, $domaineId)
    {
        $domaine = Domaine::findOrFail($domaineId);
        
        $query = $domaine->documents()
            ->withCount(['exemplaires as available_count' => function ($q) {
                $q->where('disponible', true);
            }]);

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('theme')) {
            $query->where('id_theme', $request->theme);
        }

        $books = $query->paginate(12, ['*'], 'page', $request->page);
        
        $utilisateur = Auth::user();
        $reservedCodes = Reserve::where('codeUtil', $utilisateur->codeUtil)
            ->where(function($query) {
                $query->where('etat', 'reserve')
                      ->orWhere('etat', 'emprunte');
            })
            ->pluck('codeDoc');

        $html = '';
        foreach ($books as $book) {
            $imagePath = 'images/books/' . $book->codeDoc . '.jpg';
            $defaultImage = 'images/livreDefault.png';
            $imageUrl = file_exists(public_path($imagePath)) ? asset($imagePath) : asset($defaultImage);
            
            $userHasReserved = $reservedCodes->contains($book->codeDoc);
            
            $html .= view('users.books.partials.book-card', [
                'document' => $book,
                'imageUrl' => $imageUrl,
                'defaultImage' => $defaultImage,
                'userHasReserved' => $userHasReserved
            ])->render();
        }

        return response()->json([
            'html' => $html,
            'hasMore' => $books->hasMorePages(),
            'isEmpty' => $books->isEmpty()
        ]);
    }

    public function loadMoreSearch(Request $request)
    {
        $query = $request->input('query');
        
        $documents = Document::where('titre', 'like', "%{$query}%")
            ->orWhere('auteur', 'like', "%{$query}%")
            ->orWhere('codeDoc', 'like', "%{$query}%")
            ->withCount(['exemplaires as available_count' => function ($q) {
                $q->where('disponible', true);
            }])
            ->paginate(12, ['*'], 'page', $request->page);

        $utilisateur = Auth::user();
        $reservedCodes = Reserve::where('codeUtil', $utilisateur->codeUtil)
                                ->where('etat', 'reserve')
                                ->orwhere('etat', 'emprunte')
                                ->pluck('codeDoc');

        $html = '';
        foreach ($documents as $document) {
            $imagePath = 'images/' . $document->codeDoc . '.jpg';
            $defaultImage = 'images/livreDefault.png';
            $imageUrl = file_exists(public_path($imagePath)) ? asset($imagePath) : asset($defaultImage);
            
            $userHasReserved = $reservedCodes->contains($document->codeDoc);
            
            $html .= view('users.books.partials.book-card', [
                'document' => $document,
                'imageUrl' => $imageUrl,
                'defaultImage' => $defaultImage,
                'userHasReserved' => $userHasReserved
            ])->render();
        }

        return response()->json([
            'html' => $html,
            'hasMore' => $documents->hasMorePages()
        ]);
    }
}

