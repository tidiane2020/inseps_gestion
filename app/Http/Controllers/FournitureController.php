<?php

namespace App\Http\Controllers;

use App\Models\Fourniture;
use Illuminate\Http\Request;

class FournitureController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $fournitures = Fourniture::latest()->paginate(20);
        return view('fournitures.index', compact('fournitures'));
    }

    public function create()
    {
        $this->authorizeRole(['admin', 'directeur']);
        return view('fournitures.create');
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

        Fourniture::create($validated);

        return redirect()->route('fournitures.index')
                         ->with('success', 'Fourniture enregistrée avec succès.');
    }

    public function show(Fourniture $fourniture)
    {
        return view('fournitures.show', compact('fourniture'));
    }

    public function edit(Fourniture $fourniture)
    {
        $this->authorizeRole(['admin', 'directeur']);
        return view('fournitures.edit', compact('fourniture'));
    }

    public function update(Request $request, Fourniture $fourniture)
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

        $fourniture->update($validated);

        return redirect()->route('fournitures.index')
                         ->with('success', 'Fourniture mise à jour avec succès.');
    }

    public function destroy(Fourniture $fourniture)
    {
        $this->authorizeRole(['admin', 'directeur']);
        $fourniture->delete();
        return redirect()->route('fournitures.index')
                         ->with('success', 'Fourniture supprimée avec succès.');
    }

    /** Helper pour vérifier les rôles */
    private function authorizeRole(array $roles): void
    {
        if (!in_array(auth()->user()->role, $roles)) {
            abort(403, 'Accès non autorisé.');
        }
    }
}
