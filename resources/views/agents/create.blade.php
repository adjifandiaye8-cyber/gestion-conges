@extends('layouts.app')
@section('title', 'Ajouter un agent')

@section('content')
<div class="card">
    <div class="card-header">
        <h6 class="mb-0">Informations de l'agent</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('agents.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nom <span class="text-danger">*</span></label>
                    <input type="text" name="nom" class="form-control" value="{{ old('nom') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Prénom <span class="text-danger">*</span></label>
                    <input type="text" name="prenom" class="form-control" value="{{ old('prenom') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Matricule de solde <span class="text-danger">*</span></label>
                    <input type="text" name="matricule_solde" class="form-control" value="{{ old('matricule_solde') }}" placeholder="Ex: SOL-00142" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Lieu d'affectation <span class="text-danger">*</span></label>
                    <input type="text" name="lieu_affectation" class="form-control" value="{{ old('lieu_affectation') }}" placeholder="Ex: DRH, UFR Sciences..." required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Type d'affectation <span class="text-danger">*</span></label>
                    <select name="type_affectation" class="form-select" required>
                        <option value="">-- Choisir --</option>
                        <option value="direction" {{ old('type_affectation')=='direction' ? 'selected' : '' }}>Direction</option>
                        <option value="ufr" {{ old('type_affectation')=='ufr' ? 'selected' : '' }}>UFR</option>
                        <option value="rectorat" {{ old('type_affectation')=='rectorat' ? 'selected' : '' }}>Rectorat</option>
                        <option value="vice_rectorat" {{ old('type_affectation')=='vice_rectorat' ? 'selected' : '' }}>Vice-Rectorat</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Date de prise de service <span class="text-danger">*</span></label>
                    <input type="date" name="date_prise_service" class="form-control" value="{{ old('date_prise_service') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Type de contrat <span class="text-danger">*</span></label>
                    <select name="type_contrat" class="form-select" required>
                        <option value="titulaire" {{ old('type_contrat')=='titulaire' ? 'selected' : '' }}>Titulaire</option>
                        <option value="contractuel" {{ old('type_contrat')=='contractuel' ? 'selected' : '' }}>Contractuel</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Genre <span class="text-danger">*</span></label>
                    <select name="genre" class="form-select" id="genre" onchange="toggleEnfants()" required>
                        <option value="homme" {{ old('genre')=='homme' ? 'selected' : '' }}>Homme</option>
                        <option value="femme" {{ old('genre')=='femme' ? 'selected' : '' }}>Femme</option>
                    </select>
                </div>
                <div class="col-md-4" id="enfants-div" style="display:none">
                    <label class="form-label">Nombre d'enfants</label>
                    <input type="number" name="nombre_enfants" class="form-control" value="{{ old('nombre_enfants', 0) }}" min="0" max="20">
                    <small class="text-muted">1 jour de congé supplémentaire par enfant</small>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Congés année précédente (report N-1)</label>
                    <input type="number" name="conges_annee_precedente" class="form-control" value="{{ old('conges_annee_precedente', 0) }}" min="0" max="72">
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>Enregistrer</button>
                <a href="{{ route('agents.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleEnfants() {
    const genre = document.getElementById('genre').value;
    document.getElementById('enfants-div').style.display = genre === 'femme' ? 'block' : 'none';
}
toggleEnfants();
</script>
@endpush
