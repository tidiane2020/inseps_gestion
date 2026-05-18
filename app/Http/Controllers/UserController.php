<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!in_array(auth()->user()->role, ['admin', 'directeur'])) {
                abort(403, 'Accès réservé aux administrateurs.');
            }
            return $next($request);
        });
    }

    public function index()
    {
        $users = User::orderBy('nom')->paginate(20);
        return view('personnels.index', compact('users'));
    }

    public function create()
    {
        return view('personnels.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ref_agent'  => 'nullable|string|max:100|unique:users',
            'nom'        => 'required|string|max:100',
            'prenom'     => 'nullable|string|max:100',
            'telephone'  => 'nullable|string|max:50',
            'fonction'   => 'nullable|string|max:100',
            'login'      => 'required|string|max:100|unique:users',
            'password'   => 'required|string|min:6|confirmed',
            'role'       => 'required|in:admin,directeur,personnel',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('personnels.index')
                         ->with('success', 'Utilisateur créé avec succès.');
    }

    public function edit(User $personnel)
    {
        return view('personnels.edit', compact('personnel'));
    }

    public function update(Request $request, User $personnel)
    {
        $validated = $request->validate([
            'ref_agent'  => 'nullable|string|max:100|unique:users,ref_agent,' . $personnel->id,
            'nom'        => 'required|string|max:100',
            'prenom'     => 'nullable|string|max:100',
            'telephone'  => 'nullable|string|max:50',
            'fonction'   => 'nullable|string|max:100',
            'login'      => 'required|string|max:100|unique:users,login,' . $personnel->id,
            'password'   => 'nullable|string|min:6|confirmed',
            'role'       => 'required|in:admin,directeur,personnel',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $personnel->update($validated);

        return redirect()->route('personnels.index')
                         ->with('success', 'Utilisateur mis à jour.');
    }

    public function destroy(User $personnel)
    {
        if ($personnel->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }
        $personnel->delete();
        return redirect()->route('personnels.index')
                         ->with('success', 'Utilisateur supprimé.');
    }
}
