@extends('layouts.app')
@section('title', 'Modifier Matériel – INSEPS')
@section('content')
<div class="page-header">
    <h4><i class="bi bi-pencil me-2"></i>Modifier un Matériel</h4>
</div>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <i class="bi bi-tools me-2"></i>Modification : {{ $materiel->designation }}
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                @endif
                <form action="{{ route('materiels.update', $materiel) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">N° Nomenclature</label>
                            <input type="text" name="code" class="form-control" value="{{ old('code', $materiel->code) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">N° Immatriculation</label>
                            <input type="text" name="imm" class="form-control" value="{{ old('imm', $materiel->imm) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Désignation <span class="text-danger">*</span></label>
                            <input type="text" name="designation" required class="form-control" value="{{ old('designation', $materiel->designation) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Quantité</label>
                            <input type="number" name="quantite" min="0" required class="form-control" value="{{ old('quantite', $materiel->quantite) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Prix Unitaire</label>
                            <input type="number" name="prix" min="0" step="1" class="form-control" value="{{ old('prix', $materiel->prix) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Montant</label>
                            <input type="number" name="montant" min="0" step="1" class="form-control" value="{{ old('montant', $materiel->montant) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Date Fin Vie</label>
                            <input type="date" name="datef" class="form-control" value="{{ old('datef', $materiel->datef ? $materiel->datef->format('Y-m-d') : '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Date Retrait</label>
                            <input type="date" name="dater" class="form-control" value="{{ old('datef', $materiel->datef ? $materiel->datef->format('Y-m-d') : '') }}">
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-warning"><i class="bi bi-save me-1"></i> Mettre à Jour</button>
                        <a href="{{ route('materiels.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
