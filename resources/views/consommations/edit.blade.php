@extends('layouts.app')
@section('title', 'Modifier Consommation – INSEPS')
@section('content')
<div class="page-header">
    <h4><i class="bi bi-pencil me-2"></i>Modifier une Consommation</h4>
    <p>Mettre à jour les informations de la consommation #{{ $consommation->id }}</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <i class="bi bi-arrow-left-right me-2"></i>Modification – {{ $consommation->prenom }}
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form action="{{ route('consommations.update', $consommation) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">N° Immatriculation</label>
                            <input type="text" name="imm" class="form-control"
                                   value="{{ old('imm', $consommation->imm) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">N° Bon de Sortie</label>
                            <input type="text" name="bon_entree" class="form-control"
                                   value="{{ old('bon_entree', $consommation->bon_entree) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Année Budgétaire</label>
                            <input type="text" name="annee_budget" class="form-control"
                                   value="{{ old('annee_budget', $consommation->annee_budget) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Réf. Agent</label>
                            <input type="text" name="ref_agent" class="form-control"
                                   value="{{ old('ref_agent', $consommation->ref_agent) }}">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Prénoms et Nom <span class="text-danger">*</span></label>
                            <input type="text" name="prenom" required class="form-control"
                                   value="{{ old('prenom', $consommation->prenom) }}"
                                   list="personnels-list">
                            <datalist id="personnels-list">
                                @foreach($personnels as $p)
                                    <option value="{{ $p->full_name }}">
                                @endforeach
                            </datalist>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">N° Nomenclature</label>
                            <input type="text" name="code" class="form-control"
                                   value="{{ old('code', $consommation->code) }}">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">Désignation</label>
                            <input type="text" name="designation" class="form-control"
                                   value="{{ old('designation', $consommation->designation) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Nature</label>
                            <select name="nature" class="form-select">
                                <option value="">-- Sélectionner --</option>
                                @foreach(['Fourniture','Matériel','Consommable','Équipement'] as $n)
                                <option value="{{ $n }}"
                                    {{ old('nature', $consommation->nature) == $n ? 'selected' : '' }}>{{ $n }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Quantité <span class="text-danger">*</span></label>
                            <input type="number" name="quantite" required min="1" class="form-control"
                                   value="{{ old('quantite', $consommation->quantite) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Type de Bon</label>
                            <select name="type_bon" class="form-select">
                                <option value="">-- Sélectionner --</option>
                                <option value="Remise"  {{ old('type_bon', $consommation->type_bon) == 'Remise'  ? 'selected' : '' }}>Remise</option>
                                <option value="Reprise" {{ old('type_bon', $consommation->type_bon) == 'Reprise' ? 'selected' : '' }}>Reprise</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Date de Remise</label>
                            <input type="date" name="date_remise" class="form-control"
                                   value="{{ old('date_remise', $consommation->date_remise?->format('Y-m-d')) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Date de Reprise</label>
                            <input type="date" name="date_reprise" class="form-control"
                                   value="{{ old('date_reprise', $consommation->date_reprise?->format('Y-m-d')) }}">
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-save me-1"></i> Mettre à Jour
                        </button>
                        <a href="{{ route('consommations.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
