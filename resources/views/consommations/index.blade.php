@extends('layouts.app')
@section('title', 'Gestion des Consommations – INSEPS')
@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h4><i class="bi bi-arrow-left-right me-2"></i>Gestion des Consommations</h4>
            <p>Matières du stock remises et reprises au personnel</p>
        </div>
        <div class="d-flex gap-2 no-print">
            @if(auth()->user()->isAdmin() || auth()->user()->isDirecteur())
            <a href="{{ route('consommations.create') }}" class="btn btn-success btn-sm">
                <i class="bi bi-plus-circle me-1"></i> Affectation
            </a>
            @endif
            <a href="{{ route('bons-entrees.index') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-file-earmark-text me-1"></i> Bons d'Entrée
            </a>
            <a href="{{ route('demandes.index') }}" class="btn btn-info btn-sm text-white">
                <i class="bi bi-envelope-open me-1"></i> Demandes Reçues
            </a>
            <button onclick="window.print()" class="btn btn-outline-light btn-sm">
                <i class="bi bi-printer me-1"></i> Imprimer
            </button>
        </div>
    </div>
</div>

<div class="card" id="sectionAimprimer">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-bordered mb-0" style="font-size:.85rem">
                <thead>
                    <tr>
                        <th>N° Enreg.</th>
                        <th>N° Bon Sortie</th>
                        <th>Année Budget.</th>
                        <th>Réf. Agent</th>
                        <th>Prénoms & Nom</th>
                        <th>N° Nomenclature</th>
                        <th>Désignation</th>
                        <th>Quantité</th>
                        <th>Type Bon</th>
                        <th>Date Remise</th>
                        <th>Date Reprise</th>
                        @if(auth()->user()->isAdmin() || auth()->user()->isDirecteur())
                        <th class="no-print">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($consommations as $c)
                    <tr>
                        <td>{{ $c->id }}</td>
                        <td><span class="badge bg-secondary">{{ $c->bon_entree ?? '–' }}</span></td>
                        <td>{{ $c->annee_budget ?? '–' }}</td>
                        <td>{{ $c->ref_agent ?? '–' }}</td>
                        <td class="fw-semibold">{{ $c->prenom }}</td>
                        <td>{{ $c->code ?? '–' }}</td>
                        <td>{{ $c->designation ?? '–' }}</td>
                        <td><span class="badge bg-info text-dark">{{ $c->quantite }}</span></td>
                        <td>
                            @if($c->type_bon)
                                <span class="badge bg-{{ $c->type_bon === 'Remise' ? 'success' : 'warning text-dark' }}">
                                    {{ $c->type_bon }}
                                </span>
                            @else –
                            @endif
                        </td>
                        <td>{{ $c->date_remise ? $c->date_remise->format('d/m/Y') : '–' }}</td>
                        <td>{{ $c->date_reprise ? $c->date_reprise->format('d/m/Y') : '–' }}</td>
                        @if(auth()->user()->isAdmin() || auth()->user()->isDirecteur())
                        <td class="no-print">
                            <div class="d-flex gap-1">
                                <a href="{{ route('consommations.edit', $c) }}" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('consommations.destroy', $c) }}" method="POST"
                                      onsubmit="return confirm('Supprimer cette consommation ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="12" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            Aucune consommation enregistrée.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($consommations->hasPages())
    <div class="card-footer d-flex justify-content-between align-items-center">
        <small class="text-muted">{{ $consommations->total() }} consommation(s) au total</small>
        {{ $consommations->links() }}
    </div>
    @endif
</div>
@endsection
