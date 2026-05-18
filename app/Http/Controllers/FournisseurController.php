<?php

namespace App\Http\Controllers;

use App\Models\Fournisseur;
use Illuminate\Http\Request;

class FournisseurController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index()
    {
        $fournisseurs = Fournisseur::orderBy('nom')->paginate(20);
        return view('fournisseurs.index', compact('fournisseurs'));
    }

    public function create()
    {
        $this->authorizeRole(['admin', 'directeur']);
        return view('fournisseurs.create');
    }

    public function store(Request $request)
    {
        $this->authorizeRole(['admin', 'directeur']);
        $validated = $request->validate([
            'nom'      => 'required|string|max:255',
            'adresse'  => 'nullable|string|max:255',
            'telephone'=> 'nullable|string|max:50',
            'email'    => 'nullable|email|max:255',
            'site_web' => 'nullable|string|max:255',
        ]);
        Fournisseur::create($validated);
        return redirect()->route('fournisseurs.index')
                         ->with('success', 'Fournisseur ajouté avec succès.');
    }

    public function edit(Fournisseur $fournisseur)
    {
        $this->authorizeRole(['admin', 'directeur']);
        return view('fournisseurs.edit', compact('fournisseur'));
    }

    public function update(Request $request, Fournisseur $fournisseur)
    {
        $this->authorizeRole(['admin', 'directeur']);
        $validated = $request->validate([
            'nom'      => 'required|string|max:255',
            'adresse'  => 'nullable|string|max:255',
            'telephone'=> 'nullable|string|max:50',
            'email'    => 'nullable|email|max:255',
            'site_web' => 'nullable|string|max:255',
        ]);
        $fournisseur->update($validated);
        return redirect()->route('fournisseurs.index')
                         ->with('success', 'Fournisseur mis à jour.');
    }

    public function destroy(Fournisseur $fournisseur)
    {
        $this->authorizeRole(['admin', 'directeur']);
        $fournisseur->delete();
        return redirect()->route('fournisseurs.index')
                         ->with('success', 'Fournisseur supprimé.');
    }

    private function authorizeRole(array $roles): void
    {
        if (!in_array(auth()->user()->role, $roles)) abort(403);
    }
}
