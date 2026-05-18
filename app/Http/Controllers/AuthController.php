<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    /** Affiche la page d'accueil avec les 3 portails de connexion */
    public function index()
    {
        return view('auth.index');
    }

    /** Affiche le formulaire de connexion selon le rôle */
    public function showLogin(string $role)
    {
        if (!in_array($role, ['admin', 'directeur', 'personnel'])) {
            abort(404);
        }
        return view('auth.login', compact('role'));
    }

    /** Traite la connexion */
    public function login(Request $request, string $role)
    {
        $request->validate([
            'login'    => 'required|string',
            'password' => 'required|string',
        ], [
            'login.required'    => 'Le champ Login est obligatoire.',
            'password.required' => 'Le champ Mot de passe est obligatoire.',
        ]);

        $user = User::where('login', $request->login)
                    ->where('role', $role)
                    ->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            return redirect()->route('fournitures.index')
                             ->with('success', 'Bienvenue, ' . $user->full_name . ' !');
        }

        return back()->withErrors(['login' => 'Login ou mot de passe incorrect.'])
                     ->withInput($request->only('login'));
    }

    /** Déconnexion */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success', 'Vous êtes déconnecté.');
    }
}
