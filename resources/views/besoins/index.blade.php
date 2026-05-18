@extends('layouts.app')
@section('title', 'Expressions de Besoins – INSEPS')
@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h4><i class="bi bi-card-checklist me-2"></i>Expressions de Besoins</h4>
            <p>Matières à commander – liste des besoins exprimés</p>
        </div>
        <div class="d-flex gap-2 no-print">
            <a href="{{ route('besoins.create') }}" class="btn btn-success btn-sm">
                <i class="bi bi-plus-circle me-1"></i> Ajouter un Besoin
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
                        <th>Réf. Matière</th>
                        <th>Désignation</th>
                        <th>Nature</th>
                        <th>Quantité</th>
                        <th>Date d'Enregistrement</th>
                        <th class="no-print">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($besoins as $b)
                    <tr>
                        <td>{{ $loop->iteration + ($besoins->currentPage()-1) * $besoins->perPage() }}</td>
                        <td><span class="badge bg-secondary">{{ $b->ref_matiere ?? '–' }}</span></td>
                        <td class="fw-semibold">{{ $b->designation }}</td>
                        <td>{{ $b->nature ?? '–' }}</td>
                        <td><span class="badge bg-info text-dark">{{ $b->quantite }}</span></td>
                        <td>{{ $b->created_at->format('d/m/Y') }}</td>
                        <td class="no-print">
                            <div class="d-flex gap-1">
                                <a href="{{ route('besoins.edit', $b) }}" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('besoins.destroy', $b) }}" method="POST"
                                      onsubmit="return confirm('Supprimer ce besoin ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            Aucune expression de besoin enregistrée.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($besoins->hasPages())
    <div class="card-footer d-flex justify-content-between align-items-center">
        <small class="text-muted">{{ $besoins->total() }} besoin(s) au total</small>
        {{ $besoins->links() }}
    </div>
    @endif
</div>
@endsection
