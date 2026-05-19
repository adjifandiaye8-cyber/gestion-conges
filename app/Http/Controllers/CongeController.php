<?php
namespace App\Http\Controllers;

use App\Models\{Agent, Conge};
use App\Services\CongeService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CongeController extends Controller {
    public function __construct(private CongeService $svc) {}

    public function index(Request $request) {
        $annee  = $request->annee ?? now()->year;
        $query  = Conge::with('agent')->where('annee', $annee);

        if ($s = $request->search)
            $query->whereHas('agent', fn($q) => $q
                ->where('nom','LIKE',"%{$s}%")
                ->orWhere('matricule_solde','LIKE',"%{$s}%"));

        if ($statut = $request->statut) $query->where('statut', $statut);

        $conges = $query->latest('date_cessation_service')->paginate(20)->withQueryString();
        $annees = range(now()->year, now()->year - 5);
        return view('conges.index', compact('conges','annees','annee'));
    }

    public function create(Request $request) {
        $agent = $request->agent_id ? Agent::findOrFail($request->agent_id) : null;
        return view('conges.create', compact('agent'));
    }

    public function store(Request $request) {
        $data = $request->validate([
            'agent_id'                 => 'required|exists:agents,id',
            'jours_ouvrables_demandes' => 'required|integer|min:1|max:72',
            'jours_enfants'            => 'nullable|integer|min:0|max:20',
            'date_cessation_service'   => 'required|date',
            'type_conge'               => 'required|in:normal,exceptionnel_deductible,exceptionnel_non_deductible',
            'observations'             => 'nullable|string|max:500',
        ]);

        $agent        = Agent::findOrFail($data['agent_id']);
        $annee        = Carbon::parse($data['date_cessation_service'])->year;
        $joursEnfants = $data['jours_enfants'] ?? 0;

        if ($data['type_conge'] === 'normal') {
            $check = $this->svc->verifierDroits($agent, $data['jours_ouvrables_demandes'] + $joursEnfants, $annee);
            if (!$check['valide'])
                return back()->withErrors(['jours' => $check['message']])->withInput();
        }

        $cessation = Carbon::parse($data['date_cessation_service']);
        $reprise   = $this->svc->calculerDateReprise($cessation, $data['jours_ouvrables_demandes'] + $joursEnfants);

        Conge::create([
            'agent_id'                 => $data['agent_id'],
            'annee'                    => $annee,
            'jours_ouvrables_demandes' => $data['jours_ouvrables_demandes'],
            'jours_enfants'            => $joursEnfants,
            'date_cessation_service'   => $cessation,
            'date_reprise_service'     => $reprise,
            'type_conge'               => $data['type_conge'],
            'observations'             => $data['observations'],
            'statut'                   => 'en_attente',
        ]);

        return redirect()->route('agents.show', $agent)
            ->with('success', "Congé enregistré. Date de reprise : {$reprise->format('d/m/Y')}");
    }

    public function approuver(Conge $conge) {
        $conge->update(['statut' => 'approuve', 'approuve_par' => auth()->id(), 'date_approbation' => now()]);
        return back()->with('success', 'Congé approuvé.');
    }

    public function refuser(Conge $conge) {
        $conge->update(['statut' => 'refuse']);
        return back()->with('success', 'Congé refusé.');
    }

    public function calculerReprise(Request $request) {
        $request->validate(['date_cessation' => 'required|date', 'jours_ouvrables' => 'required|integer|min:1']);
        $cessation = Carbon::parse($request->date_cessation);
        $total     = $request->jours_ouvrables + ($request->jours_enfants ?? 0);
        $reprise   = $this->svc->calculerDateReprise($cessation, $total);
        return response()->json(['date_reprise' => $reprise->format('d/m/Y')]);
    }

    public function destroy(Conge $conge) {
        $agent = $conge->agent;
        $conge->delete();
        return redirect()->route('agents.show', $agent)->with('success', 'Congé supprimé.');
    }
}
