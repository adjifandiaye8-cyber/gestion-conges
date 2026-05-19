@extends('layouts.app')
@section('title', 'Rapport par structure')

@section('topbar-actions')
    <a href="{{ route('rapports.export_pdf', request()->all()) }}" class="btn btn-danger btn-sm">
        <i class="bi bi-file-pdf me-1"></i>Exporter PDF</a>
    <a href="{{ route('rapports.index') }}" class="btn btn-secondary btn-sm ms-2">
        <i class="bi bi-arrow-left me-1"></i>Retour</a>
@endsection

@section('content')
<div class="card mb-3">
    <div class="card-header">
        <form method="GET" class="row g-2">
            <div class="col-md-3">
                <select name="annee" class="form-select form-select-sm">
                    @foreach(range(now()->year, now()->year - 5) as $a)
                        <option value="{{ $a }}" {{ $annee == $a ? 'selected' : '' }}>{{ $a }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <select name="direction" class="form-select form-select-sm">
                    <option value="">Toutes les structures</option>
                    @foreach($directions as $d)
                        <option value="{{ $d->lieu_affectation }}"
                            {{ request('direction') == $d->lieu_affectation ? 'selected' : '' }}>
                            {{ $d->lieu_affectation }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="type" class="form-select form-select-sm">
                    <option value="">Tous les types</option>
                    <option value="direction">Direction</option>
                    <option value="ufr">UFR</option>
                    <option value="rectorat">Rectorat</option>
                    <option value="vice_rectorat">Vice-Rectorat</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-secondary btn-sm w-100">Filtrer</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0">
            Rapport des congés — {{ $annee }}
            @if(request('direction')) — {{ request('direction') }} @endif
        </h6>
        <span class="badge bg-primary">{{ count($agentsData) }} agents</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>N°</th>
                    <th>Nom & Prénom</th>
                    <th>Matricule de solde</th>
                    <th>Lieu d'affectation</th>
                    <th class="text-center">Jours dus</th>
                    <th class="text-center">Jours pris</th>
                    <th class="text-center">Absences</th>
                    <th class="text-center">Jours restants</th>
                </tr>
            </thead>
            <tbody>
                @forelse($agentsData as $i => $row)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>
                        <a href="{{ route('agents.show', $row['agent']) }}">
                            {{ $row['agent']->nom_complet }}
                        </a>
                    </td>
                    <td><code>{{ $row['agent']->matricule_solde }}</code></td>
                    <td>{{ $row['agent']->lieu_affectation }}</td>
                    <td class="text-center fw-bold text-primary">{{ $row['jours_dus'] }}</td>
                    <td class="text-center">{{ $row['jours_pris'] }}</td>
                    <td class="text-center text-danger">{{ $row['absences'] }}</td>
                    <td class="text-center">
                        <span class="badge bg-{{ $row['restants'] >= 10 ? 'success' : ($row['restants'] >= 5 ? 'warning' : 'danger') }}">
                            {{ $row['restants'] }} j
                        </span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Aucun agent trouvé</td></tr>
                @endforelse
            </tbody>
            @if(count($agentsData) > 0)
            <tfoot class="table-light">
                <tr>
                    <td colspan="4" class="fw-bold">Total</td>
                    <td class="text-center fw-bold text-primary">{{ collect($agentsData)->sum('jours_dus') }}</td>
                    <td class="text-center fw-bold">{{ collect($agentsData)->sum('jours_pris') }}</td>
                    <td class="text-center fw-bold text-danger">{{ collect($agentsData)->sum('absences') }}</td>
                    <td class="text-center fw-bold">{{ collect($agentsData)->sum('restants') }}</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection
