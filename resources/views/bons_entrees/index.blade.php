@extends('layouts.app')
@section('title', "Bons d'Entrée – INSEPS")
@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h4><i class="bi bi-file-earmark-text me-2"></i>Bons d'Entrée en Stock</h4>
            <p>Gestion des bons d'entrée de fournitures et matériels</p>
        </div>
        <div class="d-flex gap-2 no-print">
            @if(auth()->user()->isAdmin() || auth()->user()->isDirecteur())
            <a href="{{ route('bons-entrees.create') }}" class="btn btn-success btn-sm">
                <i class="bi bi-plus-circle me-1"></i> Nouveau Bon d'Entrée
            </a>
            @endif
            <button onclick="window.print()" class="btn btn-outline-light btn-sm">
                <i class="bi bi-printer me-1"></i> Imprimer
            </button>
        </div>
    </div>
</div>

<div class="card" id="sectionAimprimer">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-bordered mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>N° Bon d'Entrée</th>
                        <th>Libellé</th>
                        <th>Observation</th>
                        <th>Date d'Entrée</th>
                        <th>Date de Sortie</th>
                        <th>Enregistré le</th>
                        @if(auth()->user()->isAdmin() || auth()->user()->isDirecteur())
                        <th class="no-print">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($bons as $b)
                    <tr>
                        <td>{{ $loop->iteration + ($bons->currentPage()-1)*$bons->perPage() }}</td>
                        <td>
                            <span class="badge bg-primary fs-6">{{ $b->num_bon_entree }}</span>
                        </td>
                        <td class="fw-semibold">{{ $b->libelle }}</td>
                        <td>
                            <small class="text-muted">{{ $b->observation ? Str::limit($b->observation, 60) : '–' }}</small>
                        </td>
                        <td>{{ $b->date_entree ? $b->date_entree->format('d/m/Y') : '–' }}</td>
                        <td>{{ $b->date_sortie ? $b->date_sortie->format('d/m/Y') : '–' }}</td>
                        <td>{{ $b->created_at->format('d/m/Y') }}</td>
                        @if(auth()->user()->isAdmin() || auth()->user()->isDirecteur())
                        <td class="no-print">
                            <div class="d-flex gap-1">
                                <a href="{{ route('bons-entrees.edit', $b) }}" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('bons-entrees.destroy', $b) }}" method="POST"
                                      onsubmit="return confirm('Supprimer ce bon d\'entrée ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            Aucun bon d'entrée enregistré.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($bons->hasPages())
    <div class="card-footer d-flex justify-content-between align-items-center">
        <small class="text-muted">{{ $bons->total() }} bon(s) d'entrée au total</small>
        {{ $bons->links() }}
    </div>
    @endif
</div>
@endsection
