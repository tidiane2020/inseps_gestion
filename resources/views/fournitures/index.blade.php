@extends('layouts.app')

@section('title', 'Stock en Fournitures – INSEPS')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h4><i class="bi bi-box-seam me-2"></i>Stock en Fournitures</h4>
            <p>Liste complète des fournitures de bureau en stock</p>
        </div>
        <div class="d-flex gap-2 no-print">
            @if(auth()->user()->isAdmin() || auth()->user()->isDirecteur())
            <a href="{{ route('fournitures.create') }}" class="btn btn-success btn-sm">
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
                    @forelse($fournitures as $f)
                    <tr>
                        <td>{{ $loop->iteration + ($fournitures->currentPage() - 1) * $fournitures->perPage() }}</td>
                        <td><span class="badge bg-secondary">{{ $f->code ?? '–' }}</span></td>
                        <td>{{ $f->imm ?? '–' }}</td>
                        <td class="fw-semibold">{{ $f->designation }}</td>
                        <td>
                            <span class="badge {{ $f->quantite > 0 ? 'bg-success' : 'bg-danger' }}">
                                {{ $f->quantite }}
                            </span>
                        </td>
                        <td>{{ number_format($f->prix, 0, ',', ' ') }} FCFA</td>
                        <td>{{ number_format($f->montant, 0, ',', ' ') }} FCFA</td>
                        <td>{{ $f->created_at->format('d/m/Y') }}</td>
                        <td>{{ $f->datef ? $f->datef->format('d/m/Y') : '–' }}</td>
                        <td>{{ $f->dater ? $f->dater->format('d/m/Y') : '–' }}</td>
                        @if(auth()->user()->isAdmin() || auth()->user()->isDirecteur())
                        <td class="no-print">
                            <div class="d-flex gap-1">
                                <a href="{{ route('fournitures.edit', $f) }}" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('fournitures.destroy', $f) }}" method="POST"
                                      onsubmit="return confirm('Supprimer cette fourniture ?')">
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
                            Aucune fourniture en stock pour le moment.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($fournitures->hasPages())
    <div class="card-footer d-flex justify-content-between align-items-center">
        <small class="text-muted">
            {{ $fournitures->total() }} fourniture(s) au total
        </small>
        {{ $fournitures->links() }}
    </div>
    @endif
</div>
@endsection
