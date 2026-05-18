@extends('layouts.app')
@section('title', 'Nouvelle Consommation – INSEPS')
@section('content')
<div class="page-header">
    <h4><i class="bi bi-plus-circle me-2"></i>Enregistrement d'une Consommation</h4>
    <p>Remise ou reprise de matière au personnel</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card">
            <div class="card-header bg-success text-white">
                <i class="bi bi-arrow-left-right me-2"></i>Nouvelle Affectation / Consommation
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form action="{{ route('consommations.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        {{-- Identifiants --}}
                        <div class="col-md-4">
                            <label class="form-label">N° Immatriculation</label>
                            <input type="text" name="imm" class="form-control"
                                   value="{{ old('imm') }}" placeholder="ex: IMM-001">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">N° Bon de Sortie</label>
                            <input type="text" name="bon_entree" class="form-control"
                                   value="{{ old('bon_entree') }}" placeholder="ex: BS-2024-001">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Année Budgétaire</label>
                            <input type="text" name="annee_budget" class="form-control"
                                   value="{{ old('annee_budget', date('Y')) }}" placeholder="{{ date('Y') }}">
                        </div>

                        {{-- Agent --}}
                        <div class="col-md-4">
                            <label class="form-label">Réf. Agent</label>
                            <input type="text" name="ref_agent" class="form-control"
                                   value="{{ old('ref_agent') }}" placeholder="ex: AG-001">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Prénoms et Nom <span class="text-danger">*</span></label>
                            <input type="text" name="prenom" required
                                   class="form-control @error('prenom') is-invalid @enderror"
                                   value="{{ old('prenom') }}"
                                   placeholder="Prénom(s) et nom de l'agent"
                                   list="personnels-list">
                            <datalist id="personnels-list">
                                @foreach($personnels as $p)
                                    <option value="{{ $p->full_name }}" data-ref="{{ $p->ref_agent }}">
                                @endforeach
                            </datalist>
                            @error('prenom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Matière --}}
                        <div class="col-md-4">
                            <label class="form-label">N° Compte Nomenclature</label>
                            <input type="text" name="code" class="form-control"
                                   value="{{ old('code') }}" placeholder="ex: 4711">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">Désignation de la Matière</label>
                            <input type="text" name="designation" class="form-control"
                                   value="{{ old('designation') }}"
                                   list="matieres-list" placeholder="Choisir ou saisir la matière">
                            <datalist id="matieres-list">
                                @foreach($fournitures as $f)
                                    <option value="{{ $f->designation }}">
                                @endforeach
                                @foreach($materiels as $m)
                                    <option value="{{ $m->designation }}">
                                @endforeach
                            </datalist>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Nature</label>
                            <select name="nature" class="form-select">
                                <option value="">-- Sélectionner --</option>
                                @foreach(['Fourniture','Matériel','Consommable','Équipement'] as $n)
                                <option value="{{ $n }}" {{ old('nature') == $n ? 'selected' : '' }}>{{ $n }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Quantité + Type --}}
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Quantité <span class="text-danger">*</span></label>
                            <input type="number" name="quantite" required min="1"
                                   class="form-control @error('quantite') is-invalid @enderror"
                                   value="{{ old('quantite', 1) }}">
                            @error('quantite')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Type de Bon</label>
                            <select name="type_bon" class="form-select">
                                <option value="">-- Sélectionner --</option>
                                <option value="Remise"  {{ old('type_bon') == 'Remise'  ? 'selected' : '' }}>Remise</option>
                                <option value="Reprise" {{ old('type_bon') == 'Reprise' ? 'selected' : '' }}>Reprise</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Date de Remise</label>
                            <input type="date" name="date_remise" class="form-control"
                                   value="{{ old('date_remise', date('Y-m-d')) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Date de Reprise</label>
                            <input type="date" name="date_reprise" class="form-control"
                                   value="{{ old('date_reprise') }}">
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-save me-1"></i> Enregistrer
                        </button>
                        <button type="reset" class="btn btn-secondary">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Réinitialiser
                        </button>
                        <a href="{{ route('consommations.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
