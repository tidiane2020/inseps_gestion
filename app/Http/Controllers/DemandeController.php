<?php

namespace App\Http\Controllers;

use App\Models\Demande;
use Illuminate\Http\Request;

class DemandeController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index()
    {
        $demandes = Demande::latest()->paginate(20);
        return view('demandes.index', compact('demandes'));
    }

    public function create()
    {
        return view('demandes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ref_agent'   => 'nullable|string|max:100',
            'designation' => 'required|string|max:255',
            'nature'      => 'nullable|string|max:100',
            'quantite'    => 'required|integer|min:1',
        ]);

        $validated['ref_agent'] = $validated['ref_agent'] ?? auth()->user()->ref_agent;
        $validated['statut']    = 'en_attente';

        Demande::create($validated);

        return redirect()->route('demandes.index')
                         ->with('success', 'Demande soumise avec succès.');
    }

    public function edit(Demande $demande)
    {
        $this->authorizeRole(['admin', 'directeur']);
        return view('demandes.edit', compact('demande'));
    }

    public function update(Request $request, Demande $demande)
    {
        $this->authorizeRole(['admin', 'directeur']);

        $validated = $request->validate([
            'ref_agent'   => 'nullable|string|max:100',
            'designation' => 'required|string|max:255',
            'nature'      => 'nullable|string|max:100',
            'quantite'    => 'required|integer|min:1',
            'statut'      => 'required|in:en_attente,approuve,refuse',
        ]);

        $demande->update($validated);

        return redirect()->route('demandes.index')
                         ->with('success', 'Demande mise à jour.');
    }

    public function destroy(Demande $demande)
    {
        $this->authorizeRole(['admin', 'directeur']);
        $demande->delete();
        return redirect()->route('demandes.index')
                         ->with('success', 'Demande supprimée.');
    }

    private function authorizeRole(array $roles): void
    {
        if (!in_array(auth()->user()->role, $roles)) abort(403);
    }
}
