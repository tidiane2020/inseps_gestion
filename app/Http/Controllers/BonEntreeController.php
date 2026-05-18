<?php

namespace App\Http\Controllers;

use App\Models\BonEntree;
use Illuminate\Http\Request;

class BonEntreeController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index()
    {
        $bons = BonEntree::latest()->paginate(20);
        return view('bons_entrees.index', compact('bons'));
    }

    public function create()
    {
        $this->authorizeRole(['admin', 'directeur']);
        return view('bons_entrees.create');
    }

    public function store(Request $request)
    {
        $this->authorizeRole(['admin', 'directeur']);

        $validated = $request->validate([
            'num_bon_entree' => 'required|string|max:100|unique:bons_entrees',
            'libelle'        => 'required|string|max:255',
            'observation'    => 'nullable|string',
            'date_entree'    => 'nullable|date',
            'date_sortie'    => 'nullable|date',
        ]);

        BonEntree::create($validated);

        return redirect()->route('bons-entrees.index')
                         ->with('success', 'Bon d\'entrée créé avec succès.');
    }

    public function edit(BonEntree $bonEntree)
    {
        $this->authorizeRole(['admin', 'directeur']);
        return view('bons_entrees.edit', compact('bonEntree'));
    }

    public function update(Request $request, BonEntree $bonEntree)
    {
        $this->authorizeRole(['admin', 'directeur']);

        $validated = $request->validate([
            'num_bon_entree' => 'required|string|max:100|unique:bons_entrees,num_bon_entree,' . $bonEntree->id,
            'libelle'        => 'required|string|max:255',
            'observation'    => 'nullable|string',
            'date_entree'    => 'nullable|date',
            'date_sortie'    => 'nullable|date',
        ]);

        $bonEntree->update($validated);

        return redirect()->route('bons-entrees.index')
                         ->with('success', 'Bon d\'entrée mis à jour.');
    }

    public function destroy(BonEntree $bonEntree)
    {
        $this->authorizeRole(['admin', 'directeur']);
        $bonEntree->delete();
        return redirect()->route('bons-entrees.index')
                         ->with('success', 'Bon d\'entrée supprimé.');
    }

    private function authorizeRole(array $roles): void
    {
        if (!in_array(auth()->user()->role, $roles)) abort(403);
    }
}
