<?php
namespace App\Http\Controllers;

use App\Models\Agent;
use Illuminate\Http\Request;

class AgentController extends Controller {
    public function index(Request $request) {
        $query = Agent::where('actif', true);

        if ($s = $request->search)
            $query->where(fn($q) => $q
                ->where('nom','LIKE',"%{$s}%")
                ->orWhere('prenom','LIKE',"%{$s}%")
                ->orWhere('matricule_solde','LIKE',"%{$s}%"));

        if ($d = $request->direction)
            $query->where('lieu_affectation', $d);

        $agents     = $query->orderBy('nom')->paginate(20)->withQueryString();
        $directions = Agent::distinct()->pluck('lieu_affectation');
        $annee      = now()->year;

        return view('agents.index', compact('agents','directions','annee'));
    }

    public function create() { return view('agents.create'); }

    public function store(Request $request) {
        $data = $request->validate([
            'nom'                     => 'required|string|max:100',
            'prenom'                  => 'required|string|max:100',
            'matricule_solde'         => 'required|string|unique:agents|max:50',
            'lieu_affectation'        => 'required|string|max:150',
            'type_affectation'        => 'required|in:direction,ufr,rectorat,vice_rectorat',
            'date_prise_service'      => 'required|date|before_or_equal:today',
            'type_contrat'            => 'required|in:titulaire,contractuel',
            'genre'                   => 'required|in:homme,femme',
            'nombre_enfants'          => 'nullable|integer|min:0',
            'conges_annee_precedente' => 'nullable|integer|min:0|max:72',
        ]);
        if ($data['genre'] === 'homme') $data['nombre_enfants'] = 0;

        $agent = Agent::create($data);
        return redirect()->route('agents.show', $agent)->with('success', 'Agent créé avec succès.');
    }

    public function show(Agent $agent) {
        $annee    = now()->year;
        $conges   = $agent->conges()->where('annee', $annee)->latest('date_cessation_service')->get();
        $absences = $agent->absences()->where('annee', $annee)->latest('date_absence')->get();
        return view('agents.show', compact('agent','annee','conges','absences'));
    }

    public function edit(Agent $agent) { return view('agents.edit', compact('agent')); }

    public function update(Request $request, Agent $agent) {
        $data = $request->validate([
            'nom'                     => 'required|string|max:100',
            'prenom'                  => 'required|string|max:100',
            'matricule_solde'         => "required|string|unique:agents,matricule_solde,{$agent->id}|max:50",
            'lieu_affectation'        => 'required|string|max:150',
            'type_affectation'        => 'required|in:direction,ufr,rectorat,vice_rectorat',
            'date_prise_service'      => 'required|date|before_or_equal:today',
            'type_contrat'            => 'required|in:titulaire,contractuel',
            'genre'                   => 'required|in:homme,femme',
            'nombre_enfants'          => 'nullable|integer|min:0',
            'conges_annee_precedente' => 'nullable|integer|min:0|max:72',
        ]);
        if ($data['genre'] === 'homme') $data['nombre_enfants'] = 0;
        $agent->update($data);
        return redirect()->route('agents.show', $agent)->with('success', 'Informations mises à jour.');
    }

    public function destroy(Agent $agent) {
        $agent->update(['actif' => false]);
        $agent->delete();
        return redirect()->route('agents.index')->with('success', 'Agent archivé.');
    }

    public function search(Request $request) {
        $q = $request->get('q','');
        $agents = Agent::where('actif', true)
            ->where(fn($query) => $query
                ->where('matricule_solde','LIKE',"%{$q}%")
                ->orWhere('nom','LIKE',"%{$q}%")
                ->orWhere('prenom','LIKE',"%{$q}%"))
            ->select('id','nom','prenom','matricule_solde','lieu_affectation')
            ->limit(10)->get()
            ->map(fn($a) => [
                'id'       => $a->id,
                'text'     => "{$a->prenom} {$a->nom} ({$a->matricule_solde})",
                'direction'=> $a->lieu_affectation,
            ]);
        return response()->json($agents);
    }

    public function historique(Agent $agent) {
    $conges   = $agent->conges()->orderByDesc('annee')->orderByDesc('date_cessation_service')->get();
    $absences = $agent->absences()->orderByDesc('annee')->orderByDesc('date_absence')->get();
    return view('agents.historique', compact('agent','conges','absences'));
}
}
