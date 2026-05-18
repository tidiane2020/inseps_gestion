<?php

namespace App\Http\Controllers;

use App\Models\Consommation;
use App\Models\Fourniture;
use App\Models\Materiel;
use App\Models\User;
use Illuminate\Http\Request;

class ConsommationController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index()
    {
        $consommations = Consommation::latest()->paginate(20);
        return view('consommations.index', compact('consommations'));
    }

    public function create()
    {
        $this->authorizeRole(['admin', 'directeur']);
        $fournitures = Fourniture::orderBy('designation')->get();
        $materiels   = Materiel::orderBy('designation')->get();
        $personnels  = User::where('role', 'personnel')->orderBy('nom')->get();
        return view('consommations.create', compact('fournitures', 'materiels', 'personnels'));
    }

    public function store(Request $request)
    {
        $this->authorizeRole(['admin', 'directeur']);

        $validated = $request->validate([
            'imm'          => 'nullable|string|max:100',
            'bon_entree'   => 'nullable|string|max:100',
            'annee_budget' => 'nullable|string|max:10',
            'ref_agent'    => 'nullable|string|max:100',
            'prenom'       => 'required|string|max:255',
            'code'         => 'nullable|string|max:100',
            'designation'  => 'nullable|string|max:255',
            'nature'       => 'nullable|string|max:100',
            'quantite'     => 'required|integer|min:1',
            'type_bon'     => 'nullable|string|max:100',
            'date_remise'  => 'nullable|date',
            'date_reprise' => 'nullable|date',
        ]);

        Consommation::create($validated);

        return redirect()->route('consommations.index')
                         ->with('success', 'Consommation enregistrée avec succès.');
    }

    public function edit(Consommation $consommation)
    {
        $this->authorizeRole(['admin', 'directeur']);
        $personnels = User::where('role', 'personnel')->orderBy('nom')->get();
        return view('consommations.edit', compact('consommation', 'personnels'));
    }

    public function update(Request $request, Consommation $consommation)
    {
        $this->authorizeRole(['admin', 'directeur']);

        $validated = $request->validate([
            'imm'          => 'nullable|string|max:100',
            'bon_entree'   => 'nullable|string|max:100',
            'annee_budget' => 'nullable|string|max:10',
            'ref_agent'    => 'nullable|string|max:100',
            'prenom'       => 'required|string|max:255',
            'code'         => 'nullable|string|max:100',
            'designation'  => 'nullable|string|max:255',
            'nature'       => 'nullable|string|max:100',
            'quantite'     => 'required|integer|min:1',
            'type_bon'     => 'nullable|string|max:100',
            'date_remise'  => 'nullable|date',
            'date_reprise' => 'nullable|date',
        ]);

        $consommation->update($validated);

        return redirect()->route('consommations.index')
                         ->with('success', 'Consommation mise à jour.');
    }

    public function destroy(Consommation $consommation)
    {
        $this->authorizeRole(['admin', 'directeur']);
        $consommation->delete();
        return redirect()->route('consommations.index')
                         ->with('success', 'Consommation supprimée.');
    }

    private function authorizeRole(array $roles): void
    {
        if (!in_array(auth()->user()->role, $roles)) abort(403);
    }
}
