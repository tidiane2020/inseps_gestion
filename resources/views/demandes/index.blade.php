@extends('layouts.app')
@section('title', 'Demandes de Matières – INSEPS')
@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h4><i class="bi bi-envelope-open me-2"></i>Demandes de Matières Reçues</h4>
            <p>Gestion des demandes de fournitures et matériels du personnel</p>
        </div>
        <div class="d-flex gap-2 no-print">
            <a href="{{ route('demandes.create') }}" class="btn btn-success btn-sm">
                <i class="bi bi-plus-circle me-1"></i> Nouvelle Demande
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
            <table class="table table-hover table-bordered mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Réf. Agent</th>
                        <th>Désignation</th>
                        <th>Nature</th>
                        <th>Quantité</th>
                        <th>Statut</th>
                        <th>Date Demande</th>
                        @if(auth()->user()->isAdmin() || auth()->user()->isDirecteur())
                        <th class="no-print">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($demandes as $d)
                    <tr>
                        <td>{{ $loop->iteration + ($demandes->currentPage()-1)*$demandes->perPage() }}</td>
                        <td>{{ $d->ref_agent ?? '–' }}</td>
                        <td class="fw-semibold">{{ $d->designation }}</td>
                        <td>{{ $d->nature ?? '–' }}</td>
                        <td><span class="badge bg-info text-dark">{{ $d->quantite }}</span></td>
                        <td>
                            @if($d->statut === 'approuve')
                                <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Approuvée</span>
                            @elseif($d->statut === 'refuse')
                                <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Refusée</span>
                            @else
                                <span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i>En attente</span>
                            @endif
                        </td>
                        <td>{{ $d->created_at->format('d/m/Y') }}</td>
                        @if(auth()->user()->isAdmin() || auth()->user()->isDirecteur())
                        <td class="no-print">
                            <div class="d-flex gap-1 flex-wrap">
                                <a href="{{ route('demandes.edit', $d) }}" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('demandes.destroy', $d) }}" method="POST"
                                      onsubmit="return confirm('Supprimer cette demande ?')">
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
                            Aucune demande enregistrée.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($demandes->hasPages())
    <div class="card-footer d-flex justify-content-between align-items-center">
        <small class="text-muted">{{ $demandes->total() }} demande(s) au total</small>
        {{ $demandes->links() }}
    </div>
    @endif
</div>
@endsection
