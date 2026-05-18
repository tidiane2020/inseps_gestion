@extends('layouts.app')
@section('title', 'Ajouter un Utilisateur – INSEPS')
@section('content')
<div class="page-header">
    <h4><i class="bi bi-person-plus me-2"></i>Ajouter un Utilisateur</h4>
    <p>Créer un compte pour un administrateur, directeur ou agent du personnel</p>
</div>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header bg-success text-white">
                <i class="bi bi-person me-2"></i>Nouveau Compte Utilisateur
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif
                <form action="{{ route('personnels.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Réf. Agent</label>
                            <input type="text" name="ref_agent" class="form-control @error('ref_agent') is-invalid @enderror"
                                   value="{{ old('ref_agent') }}" placeholder="ex: AG-001">
                            @error('ref_agent')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                            <input type="text" name="nom" required class="form-control @error('nom') is-invalid @enderror"
                                   value="{{ old('nom') }}" placeholder="Nom de famille">
                            @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Prénoms</label>
                            <input type="text" name="prenom" class="form-control"
                                   value="{{ old('prenom') }}" placeholder="Prénoms">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Téléphone</label>
                            <input type="text" name="telephone" class="form-control"
                                   value="{{ old('telephone') }}" placeholder="ex: 77 000 00 00">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Fonction / Poste</label>
                            <input type="text" name="fonction" class="form-control"
                                   value="{{ old('fonction') }}" placeholder="ex: Chef de service">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Login <span class="text-danger">*</span></label>
                            <input type="text" name="login" required class="form-control @error('login') is-invalid @enderror"
                                   value="{{ old('login') }}" placeholder="Identifiant unique">
                            @error('login')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Rôle <span class="text-danger">*</span></label>
                            <select name="role" required class="form-select @error('role') is-invalid @enderror">
                                <option value="">-- Sélectionner un rôle --</option>
                                <option value="admin"      {{ old('role') == 'admin'      ? 'selected' : '' }}>Administrateur</option>
                                <option value="directeur"  {{ old('role') == 'directeur'  ? 'selected' : '' }}>Directeur</option>
                                <option value="personnel"  {{ old('role') == 'personnel'  ? 'selected' : '' }}>Personnel</option>
                            </select>
                            @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Mot de Passe <span class="text-danger">*</span></label>
                            <input type="password" name="password" required
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Minimum 6 caractères">
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Confirmer le Mot de Passe <span class="text-danger">*</span></label>
                            <input type="password" name="password_confirmation" required
                                   class="form-control" placeholder="Répéter le mot de passe">
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-person-check me-1"></i> Créer le Compte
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
