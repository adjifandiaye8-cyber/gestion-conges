@extends('layouts.app')
@section('title', 'Tableau de bord')

@section('topbar-actions')
    <span class="text-muted small">Année {{ $annee }}</span>
@endsection

@section('content')

{{-- Cartes statistiques --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 bg-primary bg-opacity-10">
            <div class="card-body">
                <div class="text-muted small">Total agents</div>
                <div class="fs-3 fw-bold text-primary">{{ $stats['total_agents'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 bg-success bg-opacity-10">
            <div class="card-body">
                <div class="text-muted small">En congé</div>
                <div class="fs-3 fw-bold text-success">{{ $stats['en_conge'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 bg-warning bg-opacity-10">
            <div class="card-body">
                <div class="text-muted small">Absences ce mois</div>
                <div class="fs-3 fw-bold text-warning">{{ $stats['absences_mois'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 bg-danger bg-opacity-10">
            <div class="card-body">
                <div class="text-muted small">Alertes (≥60 jours)</div>
                <div class="fs-3 fw-bold text-danger">{{ $stats['alertes'] }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Graphiques ligne 1 --}}
<div class="row g-3 mb-4">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pb-0">
                <h6 class="mb-0">Congés par mois — {{ $annee }}</h6>
            </div>
            <div class="card-body">
                <canvas id="chartCongesMois" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pb-0">
                <h6 class="mb-0">Agents par affectation</h6>
            </div>
            <div class="card-body">
                <canvas id="chartAffectation" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Graphiques ligne 2 --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pb-0">
                <h6 class="mb-0">Absences par mois — {{ $annee }}</h6>
            </div>
            <div class="card-body">
                <canvas id="chartAbsencesMois" height="120"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pb-0">
                <h6 class="mb-0">Top 5 — Jours de congé dus</h6>
            </div>
            <div class="card-body">
                <canvas id="chartTopAgents" height="120"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Derniers congés --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0">
        <h6 class="mb-0">Dernières demandes de congé — {{ $annee }}</h6>
    </div>
    <div class="card-body p-0">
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
                    <td>{{ $c->agent->prenom }} {{ $c->agent->nom }}</td>
                    <td><span class="text-danger small">{{ $c->agent->matricule_solde }}</span></td>
                    <td>{{ $c->agent->lieu_affectation }}</td>
                    <td>{{ $c->nombre_jours_pris }}</td>
                    <td>{{ $c->date_cessation_service?->format('d/m/Y') }}</td>
                    <td>{{ $c->date_reprise_service?->format('d/m/Y') }}</td>
                    <td>
                        @php $badges = ['approuve'=>'success','en_cours'=>'primary','refuse'=>'danger','en_attente'=>'warning'] @endphp
                        <span class="badge bg-{{ $badges[$c->statut] ?? 'secondary' }}">{{ ucfirst(str_replace('_',' ',$c->statut)) }}</span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Aucun congé enregistré</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const moisLabels = ['Jan','Fév','Mar','Avr','Mai','Jun','Jul','Aoû','Sep','Oct','Nov','Déc'];

// Données depuis Laravel
const congesMoisData  = @json(collect(range(1,12))->map(fn($m) => $congesMois->get($m)?->total ?? 0));
const absencesMoisData = @json(collect(range(1,12))->map(fn($m) => $absencesMois->get($m)?->total ?? 0));
const affectationLabels = @json($parAffectation->pluck('type_affectation')->map(fn($t) => ucfirst(str_replace('_',' ',$t))));
const affectationData   = @json($parAffectation->pluck('total'));
const topAgentsLabels   = @json($topAgents->map(fn($a) => $a->prenom.' '.$a->nom)->values());
const topAgentsData     = @json($topAgents->map(fn($a) => $a->joursCongesDus())->values());

// Graphique 1 — Congés par mois
new Chart(document.getElementById('chartCongesMois'), {
    type: 'bar',
    data: {
        labels: moisLabels,
        datasets: [{
            label: 'Congés',
            data: congesMoisData,
            backgroundColor: 'rgba(13,110,253,0.15)',
            borderColor: 'rgba(13,110,253,0.8)',
            borderWidth: 2,
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});

// Graphique 2 — Affectation (doughnut)
new Chart(document.getElementById('chartAffectation'), {
    type: 'doughnut',
    data: {
        labels: affectationLabels,
        datasets: [{
            data: affectationData,
            backgroundColor: ['#0d6efd','#198754','#ffc107','#dc3545'],
            borderWidth: 2,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom', labels: { font: { size: 11 } } } }
    }
});

// Graphique 3 — Absences par mois
new Chart(document.getElementById('chartAbsencesMois'), {
    type: 'line',
    data: {
        labels: moisLabels,
        datasets: [{
            label: 'Jours d\'absence',
            data: absencesMoisData,
            borderColor: '#ffc107',
            backgroundColor: 'rgba(255,193,7,0.1)',
            fill: true,
            tension: 0.4,
            pointRadius: 4,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});

// Graphique 4 — Top agents (horizontal bar)
new Chart(document.getElementById('chartTopAgents'), {
    type: 'bar',
    data: {
        labels: topAgentsLabels,
        datasets: [{
            label: 'Jours dus',
            data: topAgentsData,
            backgroundColor: 'rgba(220,53,69,0.15)',
            borderColor: 'rgba(220,53,69,0.8)',
            borderWidth: 2,
            borderRadius: 6,
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { x: { beginAtZero: true, max: 72 } }
    }
});
</script>
@endpush
