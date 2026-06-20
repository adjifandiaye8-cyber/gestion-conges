@extends('layouts.app')
@section('title', 'Congés')
@section('topbar-actions')
    <a href="{{ route('conges.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Nouveau congé</a>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <form method="GET" class="row g-2">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm"
                    placeholder="Rechercher par nom ou matricule..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="statut" class="form-select form-select-sm">
                    <option value="">Tous les statuts</option>
                    <option value="en_attente" {{ request('statut')=='en_attente' ? 'selected' : '' }}>En attente</option>
                    <option value="approuve" {{ request('statut')=='approuve' ? 'selected' : '' }}>Approuvé</option>
                    <option value="refuse" {{ request('statut')=='refuse' ? 'selected' : '' }}>Refusé</option>
                    <option value="en_cours" {{ request('statut')=='en_cours' ? 'selected' : '' }}>En cours</option>
                    <option value="termine" {{ request('statut')=='termine' ? 'selected' : '' }}>Terminé</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="annee" class="form-select form-select-sm">
                    @foreach($annees as $a)
                        <option value="{{ $a }}" {{ $annee == $a ? 'selected' : '' }}>{{ $a }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-secondary btn-sm w-100">Filtrer</button>
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Agent</th><th>Matricule</th><th>Direction</th>
                    <th>Jours</th><th>Cessation</th><th>Reprise</th>
                    <th>Type</th><th>Statut</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($conges as $c)
                <tr>
                    <td>
                        <a href="{{ route('agents.show', $c->agent) }}">
                            {{ $c->agent->nom_complet }}
                        </a>
                    </td>
                    <td><code>{{ $c->agent->matricule_solde }}</code></td>
                    <td>{{ $c->agent->lieu_affectation }}</td>
                    <td>{{ $c->jours_ouvrables_demandes }} j</td>
                    <td>{{ $c->date_cessation_service->format('d/m/Y') }}</td>
                    <td>{{ $c->date_reprise_service->format('d/m/Y') }}</td>
                    <td>
                        <span class="badge bg-secondary">
                            {{ $c->type_conge == 'normal' ? 'Normal' : 'Exceptionnel' }}
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-{{ $c->statut_badge['class'] }}">
                            {{ $c->statut_badge['label'] }}
                        </span>
                    </td>
                    <td>
                        @if(auth()->user()->isAdmin() && $c->statut == 'en_attente')
                        <form method="POST" action="{{ route('conges.approuver', $c) }}" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-success" title="Approuver">
                                <i class="bi bi-check"></i></button>
                        </form>
                        <form method="POST" action="{{ route('conges.refuser', $c) }}" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-danger" title="Refuser">
                                <i class="bi bi-x"></i></button>
                        </form>
                        @endif
                        @if(auth()->user()->isAdmin())
                        <form method="POST" action="{{ route('conges.destroy', $c) }}" class="d-inline"
                            onsubmit="return confirm('Supprimer ce congé ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i></button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center text-muted py-4">Aucun congé trouvé</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $conges->links() }}</div>
</div>
@endsection
