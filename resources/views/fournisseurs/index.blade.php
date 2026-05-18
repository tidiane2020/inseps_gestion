@extends('layouts.app')
@section('title', 'Fournisseurs – INSEPS')
@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h4><i class="bi bi-shop me-2"></i>Fournisseurs de l'INSEPS</h4>
            <p>Gestion des fournisseurs de fournitures et matériels</p>
        </div>
        @if(auth()->user()->isAdmin() || auth()->user()->isDirecteur())
        <a href="{{ route('fournisseurs.create') }}" class="btn btn-success btn-sm no-print">
            <i class="bi bi-plus-circle me-1"></i> Ajouter un Fournisseur
        </a>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-bordered mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom du Fournisseur</th>
                        <th>Adresse</th>
                        <th>Téléphone</th>
                        <th>Email</th>
                        <th>Site Web</th>
                        <th>Date d'Enregistrement</th>
                        @if(auth()->user()->isAdmin() || auth()->user()->isDirecteur())
                        <th class="no-print">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($fournisseurs as $f)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $f->nom }}</td>
                        <td>{{ $f->adresse ?? '–' }}</td>
                        <td>{{ $f->telephone ?? '–' }}</td>
                        <td>{{ $f->email ?? '–' }}</td>
                        <td>{{ $f->site_web ? '<a href="'.$f->site_web.'" target="_blank">'.$f->site_web.'</a>' : '–' }}</td>
                        <td>{{ $f->created_at->format('d/m/Y') }}</td>
                        @if(auth()->user()->isAdmin() || auth()->user()->isDirecteur())
                        <td class="no-print">
                            <div class="d-flex gap-1">
                                <a href="{{ route('fournisseurs.edit', $f) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('fournisseurs.destroy', $f) }}" method="POST"
                                      onsubmit="return confirm('Supprimer ce fournisseur ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Aucun fournisseur enregistré.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($fournisseurs->hasPages())
    <div class="card-footer">{{ $fournisseurs->links() }}</div>
    @endif
</div>
@endsection
