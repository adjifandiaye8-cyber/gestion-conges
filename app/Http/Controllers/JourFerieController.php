<?php
namespace App\Http\Controllers;

use App\Models\JourFerie;
use Illuminate\Http\Request;

class JourFerieController extends Controller {
    public function index(Request $request) {
        $annee  = $request->annee ?? now()->year;
        $feries = JourFerie::where('annee', $annee)->orderBy('date')->get();
        $annees = range(now()->year, now()->year + 2);
        return view('jours_feries.index', compact('feries', 'annee', 'annees'));
    }

    public function store(Request $request) {
        $data = $request->validate([
            'date'        => 'required|date|unique:jours_feries,date',
            'designation' => 'required|string|max:150',
            'type'        => 'required|in:national,religieux',
        ]);
        $data['annee'] = \Carbon\Carbon::parse($data['date'])->year;
        JourFerie::create($data);
        return back()->with('success', 'Jour férié ajouté avec succès.');
    }

    public function destroy(JourFerie $jourFerie) {
        $jourFerie->delete();
        return back()->with('success', 'Jour férié supprimé.');
    }
}
