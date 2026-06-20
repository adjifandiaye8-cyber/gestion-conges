<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{DashboardController, AgentController, CongeController, AbsenceController, RapportController, JourFerieController};

// Auth
Auth::routes();

// Routes protégées (tous les utilisateurs connectés)
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('jours_feries', JourFerieController::class)->only(['index','store','destroy']);
    Route::get('/agents/{agent}/historique', [AgentController::class, 'historique'])->name('agents.historique');

    // Agents
    Route::get('/agents/search', [AgentController::class, 'search'])->name('agents.search');
    Route::get('/agents', [AgentController::class, 'index'])->name('agents.index');
    Route::get('/agents/create', [AgentController::class, 'create'])->name('agents.create');
    Route::post('/agents', [AgentController::class, 'store'])->name('agents.store');
    Route::get('/agents/{agent}', [AgentController::class, 'show'])->name('agents.show');
    Route::get('/agents/{agent}/edit', [AgentController::class, 'edit'])->name('agents.edit');
    Route::put('/agents/{agent}', [AgentController::class, 'update'])->name('agents.update');
    Route::delete('/agents/{agent}', [AgentController::class, 'destroy'])->name('agents.destroy');

    // Congés
    Route::get('/conges', [CongeController::class, 'index'])->name('conges.index');
    Route::get('/conges/create', [CongeController::class, 'create'])->name('conges.create');
    Route::post('/conges', [CongeController::class, 'store'])->name('conges.store');
    Route::post('/conges/calculer-reprise', [CongeController::class, 'calculerReprise'])->name('conges.calculer-reprise');
    Route::post('/conges/{conge}/approuver', [CongeController::class, 'approuver'])->name('conges.approuver');
    Route::post('/conges/{conge}/refuser', [CongeController::class, 'refuser'])->name('conges.refuser');
    Route::delete('/conges/{conge}', [CongeController::class, 'destroy'])->name('conges.destroy');

    // Absences
    Route::get('/absences', [AbsenceController::class, 'index'])->name('absences.index');
    Route::get('/absences/create', [AbsenceController::class, 'create'])->name('absences.create');
    Route::post('/absences', [AbsenceController::class, 'store'])->name('absences.store');
    Route::delete('/absences/{absence}', [AbsenceController::class, 'destroy'])->name('absences.destroy');

    // Rapports
    Route::get('/rapports', [RapportController::class, 'index'])->name('rapports.index');
    Route::get('/rapports/par-direction', [RapportController::class, 'parDirection'])->name('rapports.par_direction');
    Route::get('/rapports/export-pdf', [RapportController::class, 'exportPdf'])->name('rapports.export_pdf');
});
