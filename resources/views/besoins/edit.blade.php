@extends('layouts.app')
@section('title', 'Modifier Besoin – INSEPS')
@section('content')
<div class="page-header">
    <h4><i class="bi bi-pencil me-2"></i>Modifier un Besoin</h4>
</div>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <i class="bi bi-card-checklist me-2"></i>Modification : {{ $besoin->designation }}
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif
                <form action="{{ route('besoins.update', $besoin) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Référence Matière</label>
                        <input type="text" name="ref_matiere" class="form-control"
                               value="{{ old('ref_matiere', $besoin->ref_matiere) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Désignation <span class="text-danger">*</span></label>
                        <input type="text" name="designation" required class="form-control"
                               value="{{ old('designation', $besoin->designation) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nature</label>
                        <select name="nature" class="form-select">
                            <option value="">-- Sélectionner --</option>
                            @foreach(['Fourniture','Matériel','Consommable','Equipement'] as $n)
                            <option value="{{ $n }}" {{ old('nature', $besoin->nature) == $n ? 'selected' : '' }}>{{ $n }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Quantité <span class="text-danger">*</span></label>
                        <input type="number" name="quantite" required min="1" class="form-control"
                               value="{{ old('quantite', $besoin->quantite) }}">
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-save me-1"></i> Mettre à Jour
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
