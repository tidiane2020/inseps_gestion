@extends('layouts.app')
@section('title', "Nouveau Bon d'Entrée – INSEPS")
@section('content')
<div class="page-header">
    <h4><i class="bi bi-file-earmark-plus me-2"></i>Enregistrement d'un Bon d'Entrée</h4>
    <p>Créer un nouveau bon d'entrée pour le stock</p>
</div>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header bg-success text-white">
                <i class="bi bi-file-earmark-text me-2"></i>Nouveau Bon d'Entrée
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif
                <form action="{{ route('bons-entrees.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">N° Bon d'Entrée <span class="text-danger">*</span></label>
                        <input type="text" name="num_bon_entree" required
                               class="form-control @error('num_bon_entree') is-invalid @enderror"
                               value="{{ old('num_bon_entree') }}"
                               placeholder="ex: BE-2024-001">
                        @error('num_bon_entree')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Libellé <span class="text-danger">*</span></label>
                        <input type="text" name="libelle" required
                               class="form-control @error('libelle') is-invalid @enderror"
                               value="{{ old('libelle') }}"
                               placeholder="Description du bon d'entrée">
                        @error('libelle')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Observation</label>
                        <textarea name="observation" class="form-control" rows="3"
                                  placeholder="Remarques éventuelles...">{{ old('observation') }}</textarea>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Date d'Entrée</label>
                            <input type="date" name="date_entree" class="form-control"
                                   value="{{ old('date_entree', date('Y-m-d')) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Date de Sortie</label>
                            <input type="date" name="date_sortie" class="form-control"
                                   value="{{ old('date_sortie') }}">
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-save me-1"></i> Enregistrer
                        </button>
                        <a href="{{ route('bons-entrees.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
