@extends('layouts.app')
@section('title', 'Modifier Fournisseur – INSEPS')
@section('content')
<div class="page-header"><h4><i class="bi bi-pencil me-2"></i>Modifier le Fournisseur</h4></div>
<div class="row justify-content-center"><div class="col-lg-6">
    <div class="card">
        <div class="card-header bg-warning text-dark">Modification : {{ $fournisseur->nom }}</div>
        <div class="card-body">
            @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
            <form action="{{ route('fournisseurs.update', $fournisseur) }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                    <input type="text" name="nom" required class="form-control" value="{{ old('nom', $fournisseur->nom) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Adresse</label>
                    <input type="text" name="adresse" class="form-control" value="{{ old('adresse', $fournisseur->adresse) }}">
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Téléphone</label>
                        <input type="text" name="telephone" class="form-control" value="{{ old('telephone', $fournisseur->telephone) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $fournisseur->email) }}">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Site Web</label>
                    <input type="text" name="site_web" class="form-control" value="{{ old('site_web', $fournisseur->site_web) }}">
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-warning"><i class="bi bi-save me-1"></i> Mettre à Jour</button>
                    <a href="{{ route('fournisseurs.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div></div>
@endsection
