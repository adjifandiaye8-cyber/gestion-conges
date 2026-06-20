<?php
namespace App\Http\Controllers;

use App\Models\{Agent, Conge, Absence};
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller {
    public function index() {
        $annee  = now()->year;
        $agents = Agent::where('actif', true)->get();

        $stats = [
            'total_agents'  => $agents->count(),
            'en_conge'      => Conge::where('annee', $annee)->whereIn('statut', ['approuve','en_cours'])->count(),
            'absences_mois' => Absence::where('annee', $annee)->whereMonth('date_absence', now()->month)->count(),
            'alertes'       => $agents->filter(fn($a) => $a->joursCongesDus() >= 60)->count(),
        ];

        // Graphique 1 — Congés par mois
        $congesMois = Conge::where('annee', $annee)
            ->selectRaw('MONTH(date_cessation_service) as mois, COUNT(*) as total')
            ->whereNotNull('date_cessation_service')
            ->groupBy('mois')->orderBy('mois')->get()
            ->keyBy('mois');

        // Graphique 2 — Agents par type d'affectation
        $parAffectation = Agent::where('actif', true)
            ->selectRaw('type_affectation, COUNT(*) as total')
            ->groupBy('type_affectation')->get();

        // Graphique 3 — Absences par mois
        $absencesMois = Absence::where('annee', $annee)
            ->selectRaw('MONTH(date_absence) as mois, SUM(nombre_jours) as total')
            ->groupBy('mois')->orderBy('mois')->get()
            ->keyBy('mois');

        // Graphique 4 — Top 5 agents avec le plus de jours dus
        $topAgents = $agents->sortByDesc(fn($a) => $a->joursCongesDus())->take(5);

        $derniersConges = Conge::with('agent')->where('annee', $annee)->latest()->limit(10)->get();

        return view('dashboard', compact(
            'stats','derniersConges','annee',
            'congesMois','parAffectation','absencesMois','topAgents'
        ));
    }
}
