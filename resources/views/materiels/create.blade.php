@extends('layouts.app')
@section('title', 'Ajouter un Matériel – INSEPS')
@section('content')
<div class="page-header">
    <h4><i class="bi bi-plus-circle me-2"></i>Stockage des Matériels</h4>
    <p>Enregistrer un nouveau matériel dans le stock</p>
</div>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header bg-success text-white">
                <i class="bi bi-tools me-2"></i>Nouveau Matériel
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif
                <form action="{{ route('materiels.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">N° Compte Nomenclature</label>
                            <input type="text" name="code" class="form-control" value="{{ old('code') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">N° Immatriculation</label>
                            <input type="text" name="imm" class="form-control" value="{{ old('imm') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Désignation <span class="text-danger">*</span></label>
                            <input type="text" name="designation" required class="form-control @error('designation') is-invalid @enderror"
                                   value="{{ old('designation') }}">
                            @error('designation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Quantité <span class="text-danger">*</span></label>
                            <input type="number" name="quantite" min="0" required class="form-control" value="{{ old('quantite', 0) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Prix Unitaire (FCFA)</label>
                            <input type="number" name="prix" min="0" step="1" class="form-control" value="{{ old('prix', 0) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Montant (FCFA)</label>
                            <input type="number" name="montant" min="0" step="1" class="form-control" value="{{ old('montant', 0) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Date de Fin de Vie</label>
                            <input type="date" name="datef" class="form-control" value="{{ old('datef') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Date de Retrait</label>
                            <input type="date" name="dater" class="form-control" value="{{ old('dater') }}">
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-success"><i class="bi bi-save me-1"></i> Enregistrer</button>
                        <a href="{{ route('materiels.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto-calculate montant
    const qty = document.querySelector('[name="quantite"]');
    const prix = document.querySelector('[name="prix"]');
    const montant = document.querySelector('[name="montant"]');
    [qty, prix].forEach(el => el.addEventListener('input', () => {
        montant.value = (parseFloat(qty.value)||0) * (parseFloat(prix.value)||0);
    }));
</script>
@endpush