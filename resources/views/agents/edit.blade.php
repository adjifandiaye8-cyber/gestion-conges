@extends('layouts.app')
@section('title', 'Modifier un agent')

@section('content')
<div class="card">
    <div class="card-header">
        <h6 class="mb-0">Modifier : {{ $agent->nom_complet }}</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('agents.update', $agent) }}">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nom <span class="text-danger">*</span></label>
                    <input type="text" name="nom" class="form-control" value="{{ old('nom', $agent->nom) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Prénom <span class="text-danger">*</span></label>
                    <input type="text" name="prenom" class="form-control" value="{{ old('prenom', $agent->prenom) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Matricule de solde <span class="text-danger">*</span></label>
                    <input type="text" name="matricule_solde" class="form-control" value="{{ old('matricule_solde', $agent->matricule_solde) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Lieu d'affectation <span class="text-danger">*</span></label>
                    <input type="text" name="lieu_affectation" class="form-control" value="{{ old('lieu_affectation', $agent->lieu_affectation) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Type d'affectation <span class="text-danger">*</span></label>
                    <select name="type_affectation" class="form-select" required>
                        <option value="direction" {{ $agent->type_affectation=='direction' ? 'selected' : '' }}>Direction</option>
                        <option value="ufr" {{ $agent->type_affectation=='ufr' ? 'selected' : '' }}>UFR</option>
                        <option value="rectorat" {{ $agent->type_affectation=='rectorat' ? 'selected' : '' }}>Rectorat</option>
                        <option value="vice_rectorat" {{ $agent->type_affectation=='vice_rectorat' ? 'selected' : '' }}>Vice-Rectorat</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Date de prise de service
