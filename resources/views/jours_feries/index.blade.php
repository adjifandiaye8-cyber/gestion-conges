@extends('layouts.app')
@section('title', 'Jours fériés')

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Ajouter un jour férié</h6></div>
            <div class="card-body">
                <form method="POST" action="{{ route('jours_feries.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Date <span class="text-danger">*</span></label>
                        <input type="date" name="date" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Désignation <span class="text-danger">*</span></label>
                        <input type="text" name="designation" class="form-control" placeholder="Ex: Fête du Travail" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Type <span class="text-danger">*</span></label>
                        <select name="type" class="form-select" required>
                            <option value="national">National</option>
                            <option value="religieux">Religieux</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-plus-lg me-1"></i>Ajouter</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Jours fériés — {{ $annee }}</h6>
                <form method="GET" class="d-flex gap-2">
                    <select name="annee" class="form-select form-select-sm" onchange="this.form.submit()">
                        @foreach($annees as $a)
                            <option value="{{ $a }}" {{ $annee == $a ? 'selected' : '' }}>{{ $a }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Désignation</th>
                            <th>Type</th>
                            <th>Jour</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($feries as $f)
                        <tr>
                            <td>{{ $f->date->format('d/m/Y') }}</td>
                            <td>{{ $f->designation }}</td>
                            <td>
                                <span class="badge bg-{{ $f->type == 'national' ? 'primary' : 'warning' }}">
                                    {{ ucfirst($f->type) }}
                                </span>
                            </td>
                            <td>{{ ucfirst($f->date->locale('fr')->dayName) }}</td>
                            <td>
                                <form method="POST" action="{{ route('jours_feries.destroy', $f) }}"
                                    onsubmit="return confirm('Supprimer ce jour férié ?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Aucun jour férié pour {{ $annee }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
