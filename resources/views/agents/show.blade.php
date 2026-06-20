@extends('layouts.app')
@section('title', 'Dossier agent')

@section('topbar-actions')
    <a href="{{ route('agents.historique', $agent) }}" class="btn btn-secondary btn-sm me-2">
        <i class="bi bi-clock-history me-1"></i>Historique complet</a>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('agents.edit', $agent) }}" class="btn btn-outline-secondary btn-sm me-2">
            <i class="bi bi-pencil me-1"></i>Modifier</a>
    @endif
    <a href="{{ route('conges.create', ['agent_id' => $agent->id]) }}" class="btn btn-primary btn-sm me-2">
        <i class="bi bi-calendar-plus me-1"></i>Nouveau congé</a>
    <a href="{{ route('absences.create', ['agent_id' => $agent->id]) }}" class="btn btn-warning btn-sm">
        <i class="bi bi-calendar-x me-1"></i>Nouvelle absence</a>
@endsection

@section('content')
{{-- Infos agent --}}
<div class="card mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-3">
                <div class="text-muted small">Nom & Prénom</div>
                <div class="fw-bold fs-5">{{ $agent->nom_complet }}</div>
            </div>
            <div class="col-md-3">
                <div class="text-muted small">Matricule de solde</div>
                <div><code class="fs-6">{{ $agent->matricule_solde }}</code></div>
            </div>
            <div class="col-md-3">
                <div class="text-muted small">Lieu d'affectation</div>
                <div>{{ $agent->lieu_affectation }}</div>
            </div>
            <div class="col-md-3">
                <div class="text-muted small">Date de prise de service</div>
                <div>{{ $agent->date_prise_service->format('d/m/Y') }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Métriques congés --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 bg-primary bg-opacity-10 text-center p-3">
            <div class="text-muted small">Jours de congés dus</div>
            <div class="fs-2 fw-bold text-primary">{{ $agent->joursCongesDus($annee) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 bg-success bg-opacity-10 text-center p-3">
            <div class="text-muted small">Jours pris</div>
            <div class="fs-2 fw-bold text-success">{{ $agent->totalCongesPris($annee) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 bg-warning bg-opacity-10 text-center p-3">
            <div class="text-muted small">Absences déductibles</div>
            <div class="fs-2 fw-bold text-warning">{{ $agent->totalAbsencesDeductibles($annee) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 bg-info bg-opacity-10 text-center p-3">
            <div class="text-muted small">Jours restants</div>
            <div class="fs-2 fw-bold text-info">{{ $agent->joursRestants($annee) }}</div>
        </div>
    </div>
</div>

{{-- Congés --}}
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Congés — {{ $annee }}</h6>
        <a href="{{ route('conges.create', ['agent_id' => $agent->id]) }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg"></i></a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Type</th><th>Jours</th><th>Cessation</th>
                    <th>Reprise</th><th>Statut</th>
                    @if(auth()->user()->isAdmin())
                        <th>Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($conges as $c)
                <tr>
                    <td>{{ $c->type_conge == 'normal' ? 'Normal' : 'Exceptionnel' }}</td>
                    <td>{{ $c->jours_ouvrables_demandes }} j</td>
                    <td>{{ $c->date_cessation_service->format('d/m/Y') }}</td>
                    <td>{{ $c->date_reprise_service->format('d/m/Y') }}</td>
                    <td>
                        <span class="badge bg-{{ $c->statut_badge['class'] }}">
                            {{ $c->statut_badge['label'] }}
                        </span>
                    </td>
                    @if(auth()->user()->isAdmin())
                    <td>
                        @if($c->statut == 'en_attente')
                        <form method="POST" action="{{ route('conges.approuver', $c) }}" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-success"><i class="bi bi-check"></i></button>
                        </form>
                        <form method="POST" action="{{ route('conges.refuser', $c) }}" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-danger"><i class="bi bi-x"></i></button>
                        </form>
                        @endif
                        <form method="POST" action="{{ route('conges.destroy', $c) }}" class="d-inline"
                            onsubmit="return confirm('Supprimer ce congé ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                    @endif
                </tr>
                @empty
                <tr><td colspan="{{ auth()->user()->isAdmin() ? 6 : 5 }}" class="text-center text-muted py-3">Aucun congé cette année</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Absences --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Absences — {{ $annee }}</h6>
        <a href="{{ route('absences.create', ['agent_id' => $agent->id]) }}" class="btn btn-sm btn-warning">
            <i class="bi bi-plus-lg"></i></a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th><th>Jours</th><th>Type</th>
                    <th>Référence</th><th>Déduite</th>
                    @if(auth()->user()->isAdmin())
                        <th>Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($absences as $a)
                <tr>
                    <td>{{ $a->date_absence->format('d/m/Y') }}</td>
                    <td>{{ $a->nombre_jours }} j</td>
                    <td>{{ $a->label_type }}</td>
                    <td>{{ $a->reference_autorisation ?? '—' }}</td>
                    <td>
                        <span class="badge bg-{{ $a->deductible ? 'danger' : 'success' }}">
                            {{ $a->deductible ? 'Oui' : 'Non' }}
                        </span>
                    </td>
                    @if(auth()->user()->isAdmin())
                    <td>
                        <form method="POST" action="{{ route('absences.destroy', $a) }}" class="d-inline"
                            onsubmit="return confirm('Supprimer cette absence ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                    @endif
                </tr>
                @empty
                <tr><td colspan="{{ auth()->user()->isAdmin() ? 6 : 5 }}" class="text-center text-muted py-3">Aucune absence cette année</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
