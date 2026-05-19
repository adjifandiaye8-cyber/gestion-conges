<?php
namespace App\Http\Controllers;

use App\Models\Agent;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class RapportController extends Controller {
    public function index() {
        $annee = now()->year;
        $stats = [
            'total_agents' => Agent::where('actif', true)->count(),
            'en_conge'     => \App\Models\Conge::where('annee', $annee)->whereIn('statut',['approuve','en_cours'])->count(),
            'en_attente'   => \App\Models\Conge::where('annee', $annee)->where('statut','en_attente')->count(),
        ];
        $directions = Agent::where('actif', true)->select('lieu_affectation','type_affectation')->distinct()->orderBy('lieu_affectation')->get();
        return view('rapports.index', compact('stats','directions','annee'));
    }

    public function parDirection(Request $request) {
        $annee  = $request->annee ?? now()->year;
        $query  = Agent::where('actif', true);

        if ($d = $request->direction) $query->where('lieu_affectation', $d);
        if ($t = $request->type)      $query->where('type_affectation', $t);

        $agents     = $query->orderBy('nom')->get();
        $agentsData = $agents->map(fn($a) => [
            'agent'      => $a,
            'jours_dus'  => $a->joursCongesDus($annee),
            'jours_pris' => $a->totalCongesPris($annee),
            'absences'   => $a->totalAbsencesDeductibles($annee),
            'restants'   => $a->joursRestants($annee),
        ]);

        $directions = Agent::where('actif', true)->select('lieu_affectation','type_affectation')->distinct()->orderBy('lieu_affectation')->get();
        return view('rapports.par_direction', compact('agentsData','annee','directions'));
    }

    public function exportPdf(Request $request) {
        $annee  = $request->annee ?? now()->year;
        $titre  = $request->titre ?? 'Rapport des congés';
        $query  = Agent::where('actif', true);

        if ($d = $request->direction) $query->where('lieu_affectation', $d);
        if ($t = $request->type)      $query->where('type_affectation', $t);

        $agents     = $query->orderBy('lieu_affectation')->orderBy('nom')->get();
        $agentsData = $agents->map(fn($a) => [
            'agent'      => $a,
            'jours_dus'  => $a->joursCongesDus($annee),
            'jours_pris' => $a->totalCongesPris($annee),
            'absences'   => $a->totalAbsencesDeductibles($annee),
            'restants'   => $a->joursRestants($annee),
        ]);

        $pdf = Pdf::loadView('rapports.pdf', compact('agentsData','annee','titre'))
            ->setPaper('a4', 'landscape');

        return $pdf->download("rapport_conges_{$annee}.pdf");
    }
}
