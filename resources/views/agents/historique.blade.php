@extends('layouts.app')
@section('title', 'Historique — ' . $agent->nom_complet)

@section('topbar-actions')
    <a href="{{ route('agents.show', $agent) }}" class="btn btn-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Retour au dossier</a>
@endsection

@section('content')
<div class="card mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-3">
                <div class="text-muted small">Nom & Prénom</div>
                <div class="fw-bold fs-5">{{ $agent->nom_complet }}</div>
            </div>
            <div class="col-md-3">
                <div class="text-muted small">Matricule</div>
                <div><code>{{ $agent->matricule_solde }}</code></div>
            </div>
            <div class="col-md-3">
                <div class="text-muted small">Affectation</div>
                <div>{{ $agent->lieu_affectation }}</div>
            </div>
            <div class="col-md-3">
                <div class="text-muted small">Prise de service</div>
                <div>{{ $agent->date_prise_service->format('d/m/Y') }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Historique congés --}}
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0"><i class="bi bi-calendar-check me-2"></i>Historique des congés</h6>
        <span class="badge bg-primary">{{ $conges->count() }} congés</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Année</th>
                    <th>Type</th>
                    <th>Jours</th>
                    <th>Cessation</th>
                    <th>Reprise</th>
                    <th>Statut</th>
                    <th>Observations</th>
                </tr>
            </thead>
            <tbody>
                @forelse($conges as $c)
                <tr>
                    <td><span class="badge bg-secondary">{{ $c->annee }}</span></td>
                    <td>{{ $c->type_conge == 'normal' ? 'Normal' : 'Exceptionnel' }}</td>
                    <td>{{ $c->jours_ouvrables_demandes }} j</td>
                    <td>{{ $c->date_cessation_service->format('d/m/Y') }}</td>
                    <td>{{ $c->date_reprise_service->format('d/m/Y') }}</td>
                    <td>
                        <span class="badge bg-{{ $c->statut_badge['class'] }}">
                            {{ $c->statut_badge['label'] }}
                        </span>
                    </td>
                    <td>{{ $c->observations ?? '—' }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-3">Aucun congé enregistré</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Historique absences --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0"><i class="bi bi-calendar-x me-2"></i>Historique des absences</h6>
        <span class="badge bg-warning text-dark">{{ $absences->count() }} absences</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Année</th>
                    <th>Date</th>
                    <th>Jours</th>
                    <th>Type</th>
                    <th>Référence</th>
                    <th>Déduite</th>
                </tr>
            </thead>
            <tbody>
                @forelse($absences as $a)
                <tr>
                    <td><span class="badge bg-secondary">{{ $a->annee }}</span></td>
                    <td>{{ $a->date_absence->format('d/m/Y') }}</td>
                    <td>{{ $a->nombre_jours }} j</td>
                    <td>{{ $a->label_type }}</td>
                    <td>{{ $a->reference_autorisation ?? '—' }}</td>
                    <td>
                        <span class="badge bg-{{ $a->deductible ? 'danger' : 'success' }}">
                            {{ $a->deductible ? 'Oui' : 'Non' }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-3">Aucune absence enregistrée</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
