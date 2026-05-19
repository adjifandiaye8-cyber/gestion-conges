@extends('layouts.app')
@section('title', 'Nouvelle absence')

@section('content')
<div class="card">
    <div class="card-header">
        <h6 class="mb-0">Enregistrer une absence</h6>
    </div>
    <div class="alert alert-warning mx-3 mt-3 mb-0">
        <i class="bi bi-info-circle me-2"></i>
        Les absences <strong>mariage, baptême et décès d'un proche</strong> sont exceptionnelles
        et ne sont <strong>pas déduites</strong> des jours de congé.
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('absences.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Agent <span class="text-danger">*</span></label>
                    <select name="agent_id" class="form-select" required>
                        <option value="">-- Choisir un agent --</option>
                        @foreach(\App\Models\Agent::where('actif',true)->orderBy('nom')->get() as $a)
                            <option value="{{ $a->id }}"
                                {{ (isset($agent) && $agent->id == $a->id) || old('agent_id') == $a->id ? 'selected' : '' }}>
                                {{ $a->nom_complet }} ({{ $a->matricule_solde }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Type d'absence <span class="text-danger">*</span></label>
                    <select name="type_absence" class="form-select" required>
                        <option value="ordinaire">Autorisation ordinaire (déduite)</option>
                        <option value="mariage">Mariage (non déduite)</option>
                        <option value="bapteme">Baptême (non déduite)</option>
                        <option value="deces_proche">Décès d'un proche (non déduite)</option>
                        <option value="maladie">Maladie</option>
                        <option value="autre">Autre</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Date de l'absence <span class="text-danger">*</span></label>
                    <input type="date" name="date_absence" class="form-control"
                        value="{{ old('date_absence') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nombre de jours <span class="text-danger">*</span></label>
                    <input type="number" name="nombre_jours" class="form-control"
                        value="{{ old('nombre_jours', 1) }}" min="1" max="30" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Référence autorisation</label>
                    <input type="text" name="reference_autorisation" class="form-control"
                        value="{{ old('reference_autorisation') }}"
                        placeholder="Ex: AUTH-2025-001">
                </div>
                <div class="col-md-12">
                    <label class="form-label">Observations</label>
                    <input type="text" name="observations" class="form-control"
                        value="{{ old('observations') }}" placeholder="Notes éventuelles...">
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-check-lg me-1"></i>Enregistrer</button>
                <a href="{{ route('absences.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
