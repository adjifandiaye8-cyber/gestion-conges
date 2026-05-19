@extends('layouts.app')
@section('title', 'Nouveau congé')

@section('content')
<div class="card">
    <div class="card-header">
        <h6 class="mb-0">Enregistrer un congé</h6>
    </div>
    <div class="alert alert-info mx-3 mt-3 mb-0">
        <i class="bi bi-info-circle me-2"></i>
        Les jours de congé sont comptés du <strong>lundi au samedi</strong>, hors jours fériés.
        Si la cessation est un <strong>vendredi</strong>, le décompte commence le lundi suivant.
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('conges.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Agent <span class="text-danger">*</span></label>
                    <select name="agent_id" class="form-select" required>
                        <option value="">-- Choisir un agent --</option>
                        @foreach(\App\Models\Agent::where('actif',true)->orderBy('nom')->get() as $a)
                            <option value="{{ $a->id }}"
                                {{ (isset($agent) && $agent->id == $a->id) || old('agent_id') == $a->id ? 'selected' : '' }}>
                                {{ $a->nom_complet }} ({{ $a->matricule_solde }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Type de congé <span class="text-danger">*</span></label>
                    <select name="type_conge" class="form-select" required>
                        <option value="normal">Congé normal (déduit des droits)</option>
                        <option value="exceptionnel_deductible">Exceptionnel déductible</option>
                        <option value="exceptionnel_non_deductible">Exceptionnel non déductible (Recteur)</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nombre de jours ouvrables <span class="text-danger">*</span></label>
                    <input type="number" name="jours_ouvrables_demandes" id="jours"
                        class="form-control" value="{{ old('jours_ouvrables_demandes') }}"
                        min="1" max="72" required oninput="calculerReprise()">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Jours enfants (agents femmes)</label>
                    <input type="number" name="jours_enfants" id="jours_enfants"
                        class="form-control" value="{{ old('jours_enfants', 0) }}"
                        min="0" max="20" oninput="calculerReprise()">
                    <small class="text-muted">1 jour supplémentaire par enfant</small>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Date de cessation de service <span class="text-danger">*</span></label>
                    <input type="date" name="date_cessation_service" id="date_cessation"
                        class="form-control" value="{{ old('date_cessation_service') }}"
                        required oninput="calculerReprise()">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Date de reprise estimée</label>
                    <input type="text" id="date_reprise_affichage"
                        class="form-control bg-light" readonly placeholder="Calculée automatiquement...">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Observations</label>
                    <input type="text" name="observations" class="form-control"
                        value="{{ old('observations') }}" placeholder="Notes éventuelles...">
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>Enregistrer</button>
                <a href="{{ route('conges.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function calculerReprise() {
    const date    = document.getElementById('date_cessation').value;
    const jours   = parseInt(document.getElementById('jours').value) || 0;
    const enfants = parseInt(document.getElementById('jours_enfants').value) || 0;

    if (!date || jours < 1) {
        document.getElementById('date_reprise_affichage').value = '';
        return;
    }

    fetch('{{ route("conges.calculer-reprise") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            date_cessation: date,
            jours_ouvrables: jours,
            jours_enfants: enfants
        })
    })
    .then(r => r.json())
    .then(data => {
        document.getElementById('date_reprise_affichage').value = data.date_reprise;
    });
}
</script>
@endpush
