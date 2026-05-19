@extends('layouts.app')
@section('title', 'Rapports')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 bg-primary bg-opacity-10 text-center p-3">
            <div class="text-muted small">Total agents</div>
            <div class="fs-2 fw-bold text-primary">{{ $stats['total_agents'] }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 bg-success bg-opacity-10 text-center p-3">
            <div class="text-muted small">En congé</div>
            <div class="fs-2 fw-bold text-success">{{ $stats['en_conge'] }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 bg-warning bg-opacity-10 text-center p-3">
            <div class="text-muted small">En attente d'approbation</div>
            <div class="fs-2 fw-bold text-warning">{{ $stats['en_attente'] }}</div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <h6 class="mb-0">Générer un rapport par structure</h6>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('rapports.par_direction') }}" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Année</label>
                <select name="annee" class="form-select">
                    @foreach(range(now()->year, now()->year - 5) as $a)
                        <option value="{{ $a }}">{{ $a }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Direction / UFR</label>
                <select name="direction" class="form-select">
                    <option value="">Toutes les structures</option>
                    @foreach($directions as $d)
                        <option value="{{ $d->lieu_affectation }}">{{ $d->lieu_affectation }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Type de structure</label>
                <select name="type" class="form-select">
                    <option value="">Tous les types</option>
                    <option value="direction">Direction</option>
                    <option value="ufr">UFR</option>
                    <option value="rectorat">Rectorat</option>
                    <option value="vice_rectorat">Vice-Rectorat</option>
                </select>
            </div>
            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-table me-1"></i>Voir le rapport</button>
                <button type="submit" formaction="{{ route('rapports.export_pdf') }}"
                    class="btn btn-danger">
                    <i class="bi bi-file-pdf me-1"></i>Exporter en PDF</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h6 class="mb-0">Raccourcis rapports</h6>
    </div>
    <div class="card-body">
        <div class="row g-3">
            @foreach($directions as $d)
            <div class="col-md-4">
                <div class="card border h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="fw-bold">{{ $d->lieu_affectation }}</div>
                            <small class="text-muted">{{ ucfirst($d->type_affectation) }}</small>
                        </div>
                        <div class="d-flex gap-1">
                            <a href="{{ route('rapports.par_direction', ['direction' => $d->lieu_affectation, 'annee' => $annee]) }}"
                                class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-table"></i></a>
                            <a href="{{ route('rapports.export_pdf', ['direction' => $d->lieu_affectation, 'annee' => $annee, 'titre' => 'Rapport '.$d->lieu_affectation]) }}"
                                class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-file-pdf"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
