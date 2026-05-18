@extends('layouts.app')
@section('title', 'Nouvelle Demande – INSEPS')
@section('content')
<div class="page-header">
    <h4><i class="bi bi-envelope-plus me-2"></i>Soumettre une Demande de Matière</h4>
    <p>Formulaire de demande de fournitures ou matériels</p>
</div>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <i class="bi bi-envelope-open me-2"></i>Nouvelle Demande
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif
                <form action="{{ route('demandes.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Réf. Agent</label>
                        <input type="text" name="ref_agent" class="form-control"
                               value="{{ old('ref_agent', auth()->user()->ref_agent) }}"
                               placeholder="ex: AG-001">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Désignation <span class="text-danger">*</span></label>
                        <input type="text" name="designation" required
                               class="form-control @error('designation') is-invalid @enderror"
                               value="{{ old('designation') }}"
                               placeholder="Matière demandée">
                        @error('designation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nature</label>
                        <select name="nature" class="form-select">
                            <option value="">-- Sélectionner --</option>
                            @foreach(['Fourniture','Matériel','Consommable','Équipement'] as $n)
                            <option value="{{ $n }}" {{ old('nature') == $n ? 'selected' : '' }}>{{ $n }}</option>
                            @endforeach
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
                            <i class="bi bi-send me-1"></i> Soumettre la Demande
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
