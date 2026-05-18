@extends('layouts.app')
@section('title', 'Modifier Demande – INSEPS')
@section('content')
<div class="page-header">
    <h4><i class="bi bi-pencil me-2"></i>Modifier / Traiter une Demande</h4>
    <p>Mettre à jour le statut ou les informations de la demande</p>
</div>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <i class="bi bi-envelope-open me-2"></i>Traitement de la demande #{{ $demande->id }}
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif
                <form action="{{ route('demandes.update', $demande) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Réf. Agent</label>
                        <input type="text" name="ref_agent" class="form-control"
                               value="{{ old('ref_agent', $demande->ref_agent) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Désignation <span class="text-danger">*</span></label>
                        <input type="text" name="designation" required class="form-control"
                               value="{{ old('designation', $demande->designation) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nature</label>
                        <select name="nature" class="form-select">
                            <option value="">-- Sélectionner --</option>
                            @foreach(['Fourniture','Matériel','Consommable','Équipement'] as $n)
                            <option value="{{ $n }}" {{ old('nature', $demande->nature) == $n ? 'selected' : '' }}>{{ $n }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Quantité <span class="text-danger">*</span></label>
                        <input type="number" name="quantite" required min="1" class="form-control"
                               value="{{ old('quantite', $demande->quantite) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Statut <span class="text-danger">*</span></label>
                        <select name="statut" required class="form-select">
                            <option value="en_attente" {{ old('statut', $demande->statut) == 'en_attente' ? 'selected' : '' }}>
                                ⏳ En attente
                            </option>
                            <option value="approuve" {{ old('statut', $demande->statut) == 'approuve' ? 'selected' : '' }}>
                                ✅ Approuvée
                            </option>
                            <option value="refuse" {{ old('statut', $demande->statut) == 'refuse' ? 'selected' : '' }}>
                                ❌ Refusée
                            </option>
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-save me-1"></i> Mettre à Jour
                        </button>
                        <a href="{{ route('demandes.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
