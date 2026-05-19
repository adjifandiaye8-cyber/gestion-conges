@extends('layouts.app')
@section('title', 'Absences')
@section('topbar-actions')
    <a href="{{ route('absences.create') }}" class="btn btn-warning btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Nouvelle absence</a>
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
                <select name="annee" class="form-select form-select-sm">
                    @foreach(range(now()->year, now()->year - 5) as $a)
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
                    <th>Agent</th><th>Matricule</th><th>Date</th>
                    <th>Jours</th><th>Type</th><th>Référence</th>
                    <th>Déduite</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($absences as $a)
                <tr>
                    <td>
                        <a href="{{ route('agents.show', $a->agent) }}">
                            {{ $a->agent->nom_complet }}
                        </a>
                    </td>
                    <td><code>{{ $a->agent->matricule_solde }}</code></td>
                    <td>{{ $a->date_absence->format('d/m/Y') }}</td>
                    <td>{{ $a->nombre_jours }} j</td>
                    <td>{{ $a->label_type }}</td>
                    <td>{{ $a->reference_autorisation ?? '—' }}</td>
                    <td>
                        <span class="badge bg-{{ $a->deductible ? 'danger' : 'success' }}">
                            {{ $a->deductible ? 'Oui' : 'Non' }}
                        </span>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('absences.destroy', $a) }}"
                            class="d-inline" onsubmit="return confirm('Supprimer cette absence ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Aucune absence trouvée</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $absences->links() }}</div>
</div>
@endsection
