<?php

namespace App\Http\Controllers;

use App\Models\Materiel;
use Illuminate\Http\Request;

class MaterielController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $materiels = Materiel::latest()->paginate(20);
        return view('materiels.index', compact('materiels'));
    }

    public function create()
    {
        $this->authorizeRole(['admin', 'directeur']);
        return view('materiels.create');
    }

    public function store(Request $request)
    {
        $this->authorizeRole(['admin', 'directeur']);

        $validated = $request->validate([
            'code'        => 'nullable|string|max:100',
            'imm'         => 'nullable|string|max:100',
            'designation' => 'required|string|max:255',
            'quantite'    => 'required|integer|min:0',
            'prix'        => 'nullable|numeric|min:0',
            'montant'     => 'nullable|numeric|min:0',
            'datef'       => 'nullable|date',
            'dater'       => 'nullable|date',
        ]);

        Materiel::create($validated);

        return redirect()->route('materiels.index')
                         ->with('success', 'Matériel enregistré avec succès.');
    }

    public function show(Materiel $materiel)
    {
        return view('materiels.show', compact('materiel'));
    }

    public function edit(Materiel $materiel)
    {
        $this->authorizeRole(['admin', 'directeur']);
        return view('materiels.edit', compact('materiel'));
    }

    public function update(Request $request, Materiel $materiel)
    {
        $this->authorizeRole(['admin', 'directeur']);

        $validated = $request->validate([
            'code'        => 'nullable|string|max:100',
            'imm'         => 'nullable|string|max:100',
            'designation' => 'required|string|max:255',
            'quantite'    => 'required|integer|min:0',
            'prix'        => 'nullable|numeric|min:0',
            'montant'     => 'nullable|numeric|min:0',
            'datef'       => 'nullable|date',
            'dater'       => 'nullable|date',
        ]);

        $materiel->update($validated);

        return redirect()->route('materiels.index')
                         ->with('success', 'Matériel mis à jour avec succès.');
    }

    public function destroy(Materiel $materiel)
    {
        $this->authorizeRole(['admin', 'directeur']);
        $materiel->delete();
        return redirect()->route('materiels.index')
                         ->with('success', 'Matériel supprimé avec succès.');
    }

    private function authorizeRole(array $roles): void
    {
        if (!in_array(auth()->user()->role, $roles)) {
            abort(403, 'Accès non autorisé.');
        }
    }
}
