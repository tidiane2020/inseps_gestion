@extends('layouts.app')
@section('title', 'Modifier Utilisateur – INSEPS')
@section('content')
<div class="page-header">
    <h4><i class="bi bi-pencil me-2"></i>Modifier un Utilisateur</h4>
    <p>Mettre à jour le profil de {{ $personnel->full_name }}</p>
</div>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <i class="bi bi-person me-2"></i>Modification : {{ $personnel->full_name }}
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif
                <form action="{{ route('personnels.update', $personnel) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Réf. Agent</label>
                            <input type="text" name="ref_agent" class="form-control"
                                   value="{{ old('ref_agent', $personnel->ref_agent) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                            <input type="text" name="nom" required class="form-control"
                                   value="{{ old('nom', $personnel->nom) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Prénoms</label>
                            <input type="text" name="prenom" class="form-control"
                                   value="{{ old('prenom', $personnel->prenom) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Téléphone</label>
                            <input type="text" name="telephone" class="form-control"
                                   value="{{ old('telephone', $personnel->telephone) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Fonction / Poste</label>
                            <input type="text" name="fonction" class="form-control"
                                   value="{{ old('fonction', $personnel->fonction) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Login <span class="text-danger">*</span></label>
                            <input type="text" name="login" required class="form-control @error('login') is-invalid @enderror"
                                   value="{{ old('login', $personnel->login) }}">
                            @error('login')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Rôle <span class="text-danger">*</span></label>
                            <select name="role" required class="form-select">
                                <option value="admin"     {{ old('role', $personnel->role) == 'admin'     ? 'selected' : '' }}>Administrateur</option>
                                <option value="directeur" {{ old('role', $personnel->role) == 'directeur' ? 'selected' : '' }}>Directeur</option>
                                <option value="personnel" {{ old('role', $personnel->role) == 'personnel' ? 'selected' : '' }}>Personnel</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <div class="alert alert-info py-2 mb-0">
                                <small><i class="bi bi-info-circle me-1"></i>
                                    Laissez les champs mot de passe vides pour conserver l'actuel.
                                </small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nouveau Mot de Passe</label>
                            <input type="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Laisser vide pour ne pas changer">
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Confirmer le Nouveau Mot de Passe</label>
                            <input type="password" name="password_confirmation"
                                   class="form-control" placeholder="Confirmer le nouveau mot de passe">
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-save me-1"></i> Mettre à Jour
                        </button>
                        <a href="{{ route('personnels.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
