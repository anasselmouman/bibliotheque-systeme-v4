<?php

use App\Employe;
use App\Etudiant;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\EmployeController;
use App\Http\Controllers\Admin\EtudiantController;
use App\Http\Controllers\Admin\DocumentController;
use App\Http\Controllers\Admin\DomaineController;
use App\Http\Controllers\Admin\ExemplaireController;
use App\Http\Controllers\Admin\ReserveController;
use App\Http\Controllers\Admin\UtilisateurController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\User\BookController;
use Illuminate\Support\Facades\Route;


Route::get('/login', [LoginController::class,'login'])->name('login');
Route::post('/login', [LoginController::class,'tologin'])->name('tologin');
Route::delete('/logout',[LoginController::class,'logout'])->name('logout');



//ADMIN
Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admin/dashboard',[AdminController::class,'dashboard'])->name('admin.dashboard');

    // Itulisateurs =================
    Route::get('/admin/utilisateurs',     [UtilisateurController::class, 'index'])           ->name('utilisateurs.index');
    Route::get('/admin/utilisateurs/create', [UtilisateurController::class, 'create'])       ->name('utilisateurs.create');
    Route::get('/admin/utilisateurs/{codeUtil}', [UtilisateurController::class, 'show'])     ->name('utilisateurs.show');
    Route::post('/admin/utilisateurs',      [UtilisateurController::class, 'store'])         ->name('utilisateurs.store');
    Route::get('/admin/utilisateurs/{codeUtil}/edit', [UtilisateurController::class, 'edit'])->name('utilisateurs.edit');
    Route::put('/admin/utilisateurs/{codeUtil}',  [UtilisateurController::class, 'update'])  ->name('utilisateurs.update');
    Route::delete('/admin/utilisateurs/{codeUtil}',[UtilisateurController::class, 'destroy'])->name('utilisateurs.destroy');

        // Employes ----------
        Route::get('/admin/employes/create', [EmployeController::class, 'create'])    ->name('employes.create');
        Route::put('/admin/employes/{codeUtil}', [EmployeController::class, 'update'])->name('employes.update');

        // Etudiant ----------
        Route::get('/admin/etudiants/create', [EtudiantController::class, 'create'])    ->name('etudiants.create');
        Route::put('/admin/etudiants/{codeUtil}', [EtudiantController::class, 'update'])->name('etudiants.update');

    // Documents ==========================
    Route::get('/admin/documents',     [DocumentController::class, 'index'])                ->name('documents.index');
    Route::get('/admin/documents/select', [DocumentController::class, 'select'])           ->name('documents.select');
    Route::get('/admin/documents/{codeUtil}', [DocumentController::class, 'show'])         ->name('documents.show');
    Route::get('/admin/documents/{id}/create', [DocumentController::class, 'create'])       ->name('documents.create');
    Route::post('/admin/documents',      [DocumentController::class, 'store'])              ->name('documents.store');
    Route::get('/admin/documents/edit/{codeDoc}/{domain}',[DocumentController::class,'edit'])->name('documents.edit');
    Route::put('/admin/documents/{codeUtil}',  [DocumentController::class, 'update'])       ->name('documents.update');
    Route::delete('/admin/documents/{codeUtil}',[DocumentController::class, 'destroy'])     ->name('documents.destroy');
    Route::put('/documents/{codeDoc}/image', [DocumentController::class, 'updateImage'])->name('documents.updateImage');
    
        //Domaines
        Route::get('/admin/domaines/{id}', [DomaineController::class, 'index'])->name('domaine.index');

        //Exemplaire
        Route::post('/admin/documents/{codeDoc}/exemplaires', [ExemplaireController::class, 'store'])   ->name('exemplaires.store');
        Route::delete('/admin/exemplaires/{inv}',  [ExemplaireController::class, 'destroy']) ->name('exemplaires.destroy');


    // Reserves ===========================
    Route::get('/admin/reservations', [ReserveController::class,'index'])->name('reservations.index');
    Route::post('/admin/reservations/confirmer',[ ReserveController::class,'confirmer'])->name('reservations.confirmer');
    Route::post('/admin/reservations/rejeter', [ReserveController::class,'rejeter'])->name('reservations.rejeter');
    Route::post('/admin/reservations/retourner',[ ReserveController::class,'retourner'])->name('reservations.retourner');

        //reserve
        Route::get('/admin/reservations/{codeDoc}/{codeUtil}/{dateEmp}', [ReserveController::class, 'show'])->name('reservations.show');


});



//USER

Route::prefix('user')->middleware(['auth'])->name('user.')->group(function () {
    // Books
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::get('/books/search', [BookController::class, 'search'])->name('books.search');
    Route::get('/books/load-more', [BookController::class, 'loadMore'])->name('books.load-more');
    Route::get('/books/search/load-more', [BookController::class, 'loadMoreSearch'])->name('books.search.load-more');
    Route::get('/domaines/{domaineId}/load-more', [BookController::class, 'loadMoreDomaine'])->name('domaine.load-more');
    Route::post('/books/{codeDoc}/reserve', [BookController::class, 'reserve'])->name('books.reserve');
    
    // Reservations 
    Route::get('/reservations', [BookController::class, 'reservations'])->name('reservations');
    Route::delete('/reservations/{codeDoc}/cancel', [BookController::class, 'cancel'])->name('reservations.cancel');
    
    // Domains
    Route::get('/domaines', [BookController::class, 'selectDomaines'])->name('domaines');
    Route::get('/domaines/{domaineId}/books', [BookController::class, 'booksByDomaine'])->name('domaines.books');
});


Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});



Route::get('/', function () {
    return view('welcome');
});
