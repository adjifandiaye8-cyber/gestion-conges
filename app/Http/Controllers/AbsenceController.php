<?php
namespace App\Http\Controllers;

use App\Models\{Agent, Absence};
use Carbon\Carbon;
use Illuminate\Http\Request;

class AbsenceController extends Controller {
    public function index(Request $request) {
        $annee   = $request->annee ?? now()->year;
        $query   = Absence::with('agent')->where('annee', $annee);

        if ($s = $request->search)
            $query->whereHas('agent', fn($q) => $q
                ->where('nom','LIKE',"%{$s}%")
                ->orWhere('matricule_solde','LIKE',"%{$s}%"));

        $absences = $query->latest('date_absence')->paginate(20)->withQueryString();
        return view('absences.index', compact('absences','annee'));
    }

    public function create(Request $request) {
        $agent = $request->agent_id ? Agent::findOrFail($request->agent_id) : null;
        return view('absences.create', compact('agent'));
    }

    public function store(Request $request) {
        $data = $request->validate([
            'agent_id'               => 'required|exists:agents,id',
            'date_absence'           => 'required|date',
            'nombre_jours'           => 'required|integer|min:1|max:30',
            'type_absence'           => 'required|in:ordinaire,mariage,bapteme,deces_proche,maladie,autre',
            'reference_autorisation' => 'nullable|string|max:100',
            'observations'           => 'nullable|string|max:500',
        ]);

        $agent  = Agent::findOrFail($data['agent_id']);
        $annee  = Carbon::parse($data['date_absence'])->year;

        $absence = Absence::create(array_merge($data, ['annee' => $annee]));

        $msg = $absence->deductible
            ? "Absence enregistrée. {$absence->nombre_jours} jour(s) déduit(s) des congés."
            : "Absence exceptionnelle enregistrée (non déduite des congés).";

        return redirect()->route('agents.show', $agent)->with('success', $msg);
    }

    public function destroy(Absence $absence) {
        $agent = $absence->agent;
        $absence->delete();
        return redirect()->route('agents.show', $agent)->with('success', 'Absence supprimée.');
    }
}
