<?php
namespace App\Http\Controllers;

use App\Models\{Agent, Conge, Absence};

class DashboardController extends Controller {
    public function index() {
        $annee = now()->year;
        $agents = Agent::where('actif', true)->get();

        $stats = [
            'total_agents'  => $agents->count(),
            'en_conge'      => Conge::where('annee', $annee)->whereIn('statut',['approuve','en_cours'])->count(),
            'absences_mois' => Absence::where('annee', $annee)->whereMonth('date_absence', now()->month)->count(),
            'alertes'       => $agents->filter(fn($a) => $a->joursCongesDus() >= 60)->count(),
        ];

        $derniersConges = Conge::with('agent')->where('annee', $annee)->latest()->limit(10)->get();

        return view('dashboard', compact('stats','derniersConges','annee'));
    }
}
