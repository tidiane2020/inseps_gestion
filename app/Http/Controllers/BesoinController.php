<?php

namespace App\Http\Controllers;

use App\Models\Besoin;
use Illuminate\Http\Request;

class BesoinController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index()
    {
        $besoins = Besoin::latest()->paginate(20);
        return view('besoins.index', compact('besoins'));
    }

    public function create()
    {
        return view('besoins.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ref_matiere' => 'nullable|string|max:100',
            'designation' => 'required|string|max:255',
            'nature'      => 'nullable|string|max:100',
            'quantite'    => 'required|integer|min:1',
        ]);
        Besoin::create($validated);
        return redirect()->route('besoins.index')
                         ->with('success', 'Expression de besoin ajoutée.');
    }

    public function edit(Besoin $besoin)
    {
        return view('besoins.edit', compact('besoin'));
    }

    public function update(Request $request, Besoin $besoin)
    {
        $validated = $request->validate([
            'ref_matiere' => 'nullable|string|max:100',
            'designation' => 'required|string|max:255',
            'nature'      => 'nullable|string|max:100',
            'quantite'    => 'required|integer|min:1',
        ]);
        $besoin->update($validated);
        return redirect()->route('besoins.index')
                         ->with('success', 'Besoin mis à jour.');
    }

    public function destroy(Besoin $besoin)
    {
        $besoin->delete();
        return redirect()->route('besoins.index')
                         ->with('success', 'Besoin supprimé.');
    }
}
