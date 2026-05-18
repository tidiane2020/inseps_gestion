@extends('layouts.app')

@section('title', 'Stock en Matériels – INSEPS')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h4><i class="bi bi-tools me-2"></i>Stock en Matériels</h4>
            <p>Liste complète des matériels en stock</p>
        </div>
        <div class="d-flex gap-2 no-print">
            @if(auth()->user()->isAdmin() || auth()->user()->isDirecteur())
            <a href="{{ route('materiels.create') }}" class="btn btn-success btn-sm">
                <i class="bi bi-plus-circle me-1"></i> Ajouter au Stock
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
                        <th>N° Nomenclature</th>
                        <th>N° Immatriculation</th>
                        <th>Désignation</th>
                        <th>Quantité</th>
                        <th>Prix Unitaire</th>
                        <th>Montant</th>
                        <th>Date d'Enregistrement</th>
                        <th>Date Fin Vie</th>
                        <th>Date Retrait</th>
                        @if(auth()->user()->isAdmin() || auth()->user()->isDirecteur())
                        <th class="no-print">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($materiels as $m)
                    <tr>
                        <td>{{ $loop->iteration + ($materiels->currentPage() - 1) * $materiels->perPage() }}</td>
                        <td><span class="badge bg-secondary">{{ $m->code ?? '–' }}</span></td>
                        <td>{{ $m->imm ?? '–' }}</td>
                        <td class="fw-semibold">{{ $m->designation }}</td>
                        <td>
                            <span class="badge {{ $m->quantite > 0 ? 'bg-success' : 'bg-danger' }}">
                                {{ $m->quantite }}
                            </span>
                        </td>
                        <td>{{ number_format($m->prix, 0, ',', ' ') }} FCFA</td>
                        <td>{{ number_format($m->montant, 0, ',', ' ') }} FCFA</td>
                        <td>{{ $m->created_at->format('d/m/Y') }}</td>
                        <td>{{ $m->datef ? $m->datef->format('d/m/Y') : '–' }}</td>
                        <td>{{ $m->dater ? $m->dater->format('d/m/Y') : '–' }}</td>
                        @if(auth()->user()->isAdmin() || auth()->user()->isDirecteur())
                        <td class="no-print">
                            <div class="d-flex gap-1">
                                <a href="{{ route('materiels.edit', $m) }}" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('materiels.destroy', $m) }}" method="POST"
                                      onsubmit="return confirm('Supprimer ce matériel ?')">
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
                        <td colspan="11" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            Aucun matériel en stock pour le moment.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($materiels->hasPages())
    <div class="card-footer d-flex justify-content-between align-items-center">
        <small class="text-muted">{{ $materiels->total() }} matériel(s) au total</small>
        {{ $materiels->links() }}
    </div>
    @endif
</div>
@endsection
