@extends('layouts.app')
@section('title', 'Ajouter un Fournisseur – INSEPS')
@section('content')
<div class="page-header"><h4><i class="bi bi-shop me-2"></i>Ajouter un Fournisseur</h4></div>
<div class="row justify-content-center"><div class="col-lg-6">
    <div class="card">
        <div class="card-header bg-success text-white">Nouveau Fournisseur</div>
        <div class="card-body">
            @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
            <form action="{{ route('fournisseurs.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                    <input type="text" name="nom" required class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom') }}">
                    @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Adresse</label>
                    <input type="text" name="adresse" class="form-control" value="{{ old('adresse') }}">
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Téléphone</label>
                        <input type="text" name="telephone" class="form-control" value="{{ old('telephone') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Site Web</label>
                    <input type="text" name="site_web" class="form-control" value="{{ old('site_web') }}" placeholder="https://...">
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success"><i class="bi bi-save me-1"></i> Enregistrer</button>
                    <a href="{{ route('fournisseurs.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div></div>
@endsection
