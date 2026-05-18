@extends('layouts.app')
@section('title', 'Ajouter un Besoin – INSEPS')
@section('content')
<div class="page-header">
    <h4><i class="bi bi-plus-circle me-2"></i>Exprimer un Besoin</h4>
    <p>Ajouter une matière à commander au catalogue des besoins</p>
</div>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <i class="bi bi-card-checklist me-2"></i>Nouvelle Expression de Besoin
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif
                <form action="{{ route('besoins.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Référence Matière</label>
                        <input type="text" name="ref_matiere" class="form-control"
                               value="{{ old('ref_matiere') }}" placeholder="ex: MAT-001">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Désignation <span class="text-danger">*</span></label>
                        <input type="text" name="designation" required
                               class="form-control @error('designation') is-invalid @enderror"
                               value="{{ old('designation') }}" placeholder="Description du matériel à commander">
                        @error('designation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nature</label>
                        <select name="nature" class="form-select">
                            <option value="">-- Sélectionner --</option>
                            <option value="Fourniture" {{ old('nature') == 'Fourniture' ? 'selected' : '' }}>Fourniture</option>
                            <option value="Matériel" {{ old('nature') == 'Matériel' ? 'selected' : '' }}>Matériel</option>
                            <option value="Consommable" {{ old('nature') == 'Consommable' ? 'selected' : '' }}>Consommable</option>
                            <option value="Equipement" {{ old('nature') == 'Equipement' ? 'selected' : '' }}>Équipement</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Quantité <span class="text-danger">*</span></label>
                        <input type="number" name="quantite" required min="1"
                               class="form-control @error('quantite') is-invalid @enderror"
                               value="{{ old('quantite', 1) }}">
                        @error('quantite')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-save me-1"></i> Enregistrer
                        </button>
                        <a href="{{ route('besoins.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
