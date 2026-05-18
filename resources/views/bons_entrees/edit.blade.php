@extends('layouts.app')
@section('title', "Modifier Bon d'Entrée – INSEPS")
@section('content')
<div class="page-header">
    <h4><i class="bi bi-pencil me-2"></i>Modifier un Bon d'Entrée</h4>
</div>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <i class="bi bi-file-earmark-text me-2"></i>Modification : {{ $bonEntree->num_bon_entree }}
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif
                <form action="{{ route('bons-entrees.update', $bonEntree) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">N° Bon d'Entrée <span class="text-danger">*</span></label>
                        <input type="text" name="num_bon_entree" required
                               class="form-control @error('num_bon_entree') is-invalid @enderror"
                               value="{{ old('num_bon_entree', $bonEntree->num_bon_entree) }}">
                        @error('num_bon_entree')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Libellé <span class="text-danger">*</span></label>
                        <input type="text" name="libelle" required class="form-control"
                               value="{{ old('libelle', $bonEntree->libelle) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Observation</label>
                        <textarea name="observation" class="form-control" rows="3">{{ old('observation', $bonEntree->observation) }}</textarea>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Date d'Entrée</label>
                            <input type="date" name="date_entree" class="form-control"
                                   value="{{ old('date_entree', $bonEntree->date_entree?->format('Y-m-d')) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Date de Sortie</label>
                            <input type="date" name="date_sortie" class="form-control"
                                   value="{{ old('date_sortie', $bonEntree->date_sortie?->format('Y-m-d')) }}">
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-save me-1"></i> Mettre à Jour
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
