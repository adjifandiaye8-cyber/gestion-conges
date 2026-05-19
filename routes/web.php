<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{DashboardController, AgentController, CongeController, AbsenceController, RapportController};

// Auth
Auth::routes();

// Routes protégées
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Agents
    Route::get('/agents/search', [AgentController::class, 'search'])->name('agents.search');
    Route::resource('agents', AgentController::class);

    // Congés
    Route::post('/conges/{conge}/approuver', [CongeController::class, 'approuver'])->name('conges.approuver');
    Route::post('/conges/{conge}/refuser',   [CongeController::class, 'refuser'])->name('conges.refuser');
    Route::post('/conges/calculer-reprise',  [CongeController::class, 'calculerReprise'])->name('conges.calculer-reprise');
    Route::resource('conges', CongeController::class)->except(['edit','update','show']);

    // Absences
    Route::resource('absences', AbsenceController::class)->only(['index','create','store','destroy']);

    // Rapports
    Route::get('/rapports',               [RapportController::class, 'index'])->name('rapports.index');
    Route::get('/rapports/par-direction', [RapportController::class, 'parDirection'])->name('rapports.par_direction');
    Route::get('/rapports/export-pdf',    [RapportController::class, 'exportPdf'])->name('rapports.export_pdf');
});
