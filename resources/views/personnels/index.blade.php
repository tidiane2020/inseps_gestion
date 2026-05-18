@extends('layouts.app')
@section('title', 'Gestion des Utilisateurs – INSEPS')
@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h4><i class="bi bi-people me-2"></i>Gestion des Utilisateurs INSEPS</h4>
            <p>Administrateurs, Directeurs et Personnel</p>
        </div>
        <a href="{{ route('personnels.create') }}" class="btn btn-success btn-sm no-print">
            <i class="bi bi-person-plus me-1"></i> Ajouter un Utilisateur
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-bordered mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Réf. Agent</th>
                        <th>Nom Complet</th>
                        <th>Téléphone</th>
                        <th>Fonction</th>
                        <th>Login</th>
                        <th>Rôle</th>
                        <th>Inscrit le</th>
                        <th class="no-print">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                    <tr>
                        <td>{{ $loop->iteration + ($users->currentPage()-1)*$users->perPage() }}</td>
                        <td><span class="badge bg-secondary">{{ $u->ref_agent ?? '–' }}</span></td>
                        <td class="fw-semibold">{{ $u->full_name }}</td>
                        <td>{{ $u->telephone ?? '–' }}</td>
                        <td>{{ $u->fonction ?? '–' }}</td>
                        <td><code>{{ $u->login }}</code></td>
                        <td>
                            @if($u->role === 'admin')
                                <span class="badge badge-admin">Admin</span>
                            @elseif($u->role === 'directeur')
                                <span class="badge badge-directeur">Directeur</span>
                            @else
                                <span class="badge badge-personnel">Personnel</span>
                            @endif
                        </td>
                        <td>{{ $u->created_at->format('d/m/Y') }}</td>
                        <td class="no-print">
                            <div class="d-flex gap-1">
                                <a href="{{ route('personnels.edit', $u) }}" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if($u->id !== auth()->id())
                                <form action="{{ route('personnels.destroy', $u) }}" method="POST"
                                      onsubmit="return confirm('Supprimer cet utilisateur ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            <i class="bi bi-people fs-3 d-block mb-2"></i>
                            Aucun utilisateur enregistré.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($users->hasPages())
    <div class="card-footer d-flex justify-content-between align-items-center">
        <small class="text-muted">{{ $users->total() }} utilisateur(s) au total</small>
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection
