<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Utilisateur;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function tologin(Request $req)
    {
        $req->validate([
            'codeUtil' => 'required',
            'pass' => 'required',
        ]);

        $user = Utilisateur::where('codeUtil', $req->codeUtil)->first();
        
        if ($user){
            if(Hash::check($req->pass, $user->pass)){
                Auth::login($user, $req->remember);
                if ($user->type === 'admin') {
                    return redirect('/admin/dashboard');
                } else {
                    return redirect('/user/books');
                }
            } 
            return back()->withErrors(['codeUtil' => "Le mot de passe est incorrect"]);
        }
        return back()->withErrors(['codeUtil' => "Ce compte n'existe pas"]);
    }

    public function logout(){
        Auth::logout();
        return redirect('/login');
    }
}
