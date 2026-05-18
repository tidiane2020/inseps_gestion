@extends('layouts.app')

@section('title', 'Modifier Fourniture – INSEPS')

@section('content')
<div class="page-header">
    <h4><i class="bi bi-pencil me-2"></i>Modifier une Fourniture</h4>
    <p>Mettre à jour les informations de la fourniture</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <i class="bi bi-box-seam me-2"></i>Modification : {{ $fourniture->designation }}
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form action="{{ route('fournitures.update', $fourniture) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">N° Compte Nomenclature</label>
                            <input type="text" name="code" class="form-control"
                                   value="{{ old('code', $fourniture->code) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">N° Immatriculation</label>
                            <input type="text" name="imm" class="form-control"
                                   value="{{ old('imm', $fourniture->imm) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Désignation <span class="text-danger">*</span></label>
                            <input type="text" name="designation" required class="form-control @error('designation') is-invalid @enderror"
                                   value="{{ old('designation', $fourniture->designation) }}">
                            @error('designation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Quantité <span class="text-danger">*</span></label>
                            <input type="number" name="quantite" min="0" required class="form-control"
                                   value="{{ old('quantite', $fourniture->quantite) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Prix Unitaire (FCFA)</label>
                            <input type="number" name="prix" min="0" step="1" class="form-control"
                                   value="{{ old('prix', $fourniture->prix) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Montant (FCFA)</label>
                            <input type="number" name="montant" min="0" step="1" class="form-control"
                                   value="{{ old('montant', $fourniture->montant) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Date de Fin de Vie</label>
                            <input type="date" name="datef" class="form-control"
                            value="{{ old('datef', $fourniture->datef ? $fourniture->datef->format('Y-m-d') : '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Date de Retrait</label>
                            <input type="date" name="dater" class="form-control"
                            value="{{ old('dater', $fourniture->dater ? $fourniture->dater->format('Y-m-d') : '') }}">
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-save me-1"></i> Mettre à Jour
                        </button>
                        <a href="{{ route('fournitures.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
