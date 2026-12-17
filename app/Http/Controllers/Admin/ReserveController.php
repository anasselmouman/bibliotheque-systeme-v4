<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Reserve;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReserveController extends Controller
{

    public function index(Request $request)
    {
        $tab = $request->get('tab', 'attente');
    
        $query = Reserve::with(['utilisateur', 'document']);
    
        if ($tab === 'attente') {
            $query->where('etat', 'reserve');
        } elseif ($tab === 'empruntes') {
            $query->where('etat', 'emprunte');
        } else {
            $query->whereIn('etat', ['retourne', 'rejete']);
        }

        
        if ($request->filled('codeUtil')) {
            $query->where('codeUtil', 'like', '%' . $request->codeUtil . '%')
                  ->orWhere('inv','like', '%' . $request->codeUtil . '%');
        }
        if ($request->filled('codeDoc')) {
            $query->where('codeDoc', 'like', '%' . $request->codeDoc . '%')
                  ->orWhere('inv','like', '%' . $request->codeDoc . '%');
        }
        if ($request->filled('date_debut') && $request->filled('date_fin')) {
            $query->whereBetween('dateEmp', [$request->date_debut, $request->date_fin]);
        } elseif ($request->filled('date_debut')) {
            $query->where('dateEmp', '>=', $request->date_debut);
        } elseif ($request->filled('date_fin')) {
            $query->where('dateEmp', '<=', $request->date_fin);
        }
        
        $reservations = $query->paginate(80);
    
        return view('admin.reservations.index', compact('tab', 'reservations'));
    }


    public function show($codeDoc, $codeUtil, $dateEmp)
    {
        $reservation = Reserve::with(['utilisateur', 'document'])
            ->where('codeDoc', $codeDoc)
            ->where('codeUtil', $codeUtil)
            ->where('dateEmp', $dateEmp)
            ->firstOrFail();
    
        $exemplairesDispos = $reservation->document
            ->exemplaires()
            ->where('disponible', true)
            ->get();
    
        return view('admin.reservations.show', compact('reservation', 'exemplairesDispos'));
    }

    
    public function confirmer(Request $request)
    {
        $request->validate([
            'inv' => 'required|exists:exemplaires,inv'
        ]);
    
        DB::table('reserves')
            ->where('codeDoc', $request->codeDoc)
            ->where('codeUtil', $request->codeUtil)
            ->where('dateEmp', $request->dateEmp)
            ->update([
                'etat' => 'emprunte',
                'inv' => $request->inv,
                'updated_at' => now(),
            ]);
    
        return redirect()->route('reservations.index')->with('success', 'Réservation confirmée avec exemplaire.');
    }
    
    public function rejeter(Request $request)
    {
        DB::table('reserves')
            ->where('codeDoc', $request->codeDoc)
            ->where('codeUtil', $request->codeUtil)
            ->where('dateEmp', $request->dateEmp)
            ->update([
                'etat' => 'rejete',
                'updated_at' => now(),
            ]);
    
        return redirect()->route('reservations.index')->with('success', 'Réservation rejetée.');
    }
    
    public function retourner(Request $request)
    {
        DB::table('reserves')
            ->where('codeDoc', $request->codeDoc)
            ->where('codeUtil', $request->codeUtil)
            ->where('dateEmp', $request->dateEmp)
            ->update([
                'etat' => 'retourne',
                'dateRetour' => now(),
                'updated_at' => now(),
            ]);
    
        return redirect()->back()->with('success', 'Document retourné avec succès.');
    }
    

}

