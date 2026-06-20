@extends('layouts.app')
@section('title', 'Agents')
@section('topbar-actions')
    @if(auth()->user()->isAdmin())
    <a href="{{ route('agents.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Ajouter un agent</a>
    @endif
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <form method="GET" class="row g-2">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control form-control-sm"
                    placeholder="Rechercher par nom ou matricule..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <select name="direction" class="form-select form-select-sm">
                    <option value="">Toutes les directions</option>
                    @foreach($directions as $d)
                        <option value="{{ $d }}" {{ request('direction') == $d ? 'selected' : '' }}>{{ $d }}</option>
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
                    <th>Nom & Prénom</th>
                    <th>Matricule</th>
                    <th>Lieu d'affectation</th>
                    <th class="text-center">Jours dus</th>
                    <th class="text-center">Jours pris</th>
                    <th class="text-center">Absences</th>
                    <th class="text-center">Restants</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($agents as $agent)
                <tr>
                    <td><strong>{{ $agent->nom_complet }}</strong></td>
                    <td><code>{{ $agent->matricule_solde }}</code></td>
                    <td>{{ $agent->lieu_affectation }}</td>
                    <td class="text-center text-primary fw-bold">{{ $agent->joursCongesDus($annee) }}</td>
                    <td class="text-center">{{ $agent->totalCongesPris($annee) }}</td>
                    <td class="text-center text-danger">{{ $agent->totalAbsencesDeductibles($annee) }}</td>
                    <td class="text-center">
                        @php $r = $agent->joursRestants($annee) @endphp
                        <span class="badge bg-{{ $r >= 10 ? 'success' : ($r >= 5 ? 'warning' : 'danger') }}">
                            {{ $r }} j
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('agents.show', $agent) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i></a>
                        @if(auth()->user()->isAdmin())
                        <a href="{{ route('agents.edit', $agent) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-pencil"></i></a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Aucun agent trouvé</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $agents->links() }}
    </div>
</div>
@endsection
