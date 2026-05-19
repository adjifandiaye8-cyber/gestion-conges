@extends('layouts.app')
@section('title', 'Tableau de bord')
@section('topbar-actions')
    <a href="{{ route('conges.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Nouveau congé</a>
@endsection

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 bg-primary bg-opacity-10">
            <div class="card-body">
                <div class="text-muted small">Total agents</div>
                <div class="fs-2 fw-bold text-primary">{{ $stats['total_agents'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 bg-success bg-opacity-10">
            <div class="card-body">
                <div class="text-muted small">En congé</div>
                <div class="fs-2 fw-bold text-success">{{ $stats['en_conge'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 bg-warning bg-opacity-10">
            <div class="card-body">
                <div class="text-muted small">Absences ce mois</div>
                <div class="fs-2 fw-bold text-warning">{{ $stats['absences_mois'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 bg-danger bg-opacity-10">
            <div class="card-body">
                <div class="text-muted small">Alertes (≥60 jours)</div>
                <div class="fs-2 fw-bold text-danger">{{ $stats['alertes'] }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Dernières demandes de congé — {{ $annee }}</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Agent</th><th>Matricule</th><th>Direction</th>
                    <th>Jours</th><th>Cessation</th><th>Reprise</th><th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse($derniersConges as $c)
                <tr>
                    <td><a href="{{ route('agents.show', $c->agent) }}">{{ $c->agent->nom_complet }}</a></td>
                    <td><code>{{ $c->agent->matricule_solde }}</code></td>
                    <td>{{ $c->agent->lieu_affectation }}</td>
                    <td>{{ $c->jours_ouvrables_demandes }} j</td>
                    <td>{{ $c->date_cessation_service->format('d/m/Y') }}</td>
                    <td>{{ $c->date_reprise_service->format('d/m/Y') }}</td>
                    <td><span class="badge bg-{{ $c->statut_badge['class'] }}">{{ $c->statut_badge['label'] }}</span></td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Aucun congé enregistré</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
