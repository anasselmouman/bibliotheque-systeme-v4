<?php

namespace App\Http\Controllers\Admin;

use App\Document;
use App\Employe;
use App\Etudiant;
use App\Http\Controllers\Controller;
use App\Reserve;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
{
    $docsCount = Document::count();
    $etudiantsCount = Etudiant::count();
    $employesCount = Employe::count();
    $reservationsCount = Reserve::where('etat','reserve')->count();

    return view('admin.dashboard', compact('docsCount', 'etudiantsCount', 'employesCount', 'reservationsCount'));
}

}
