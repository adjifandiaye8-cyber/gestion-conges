<?php
namespace App\Services;

use Carbon\Carbon;
use App\Models\JourFerie;
use App\Models\Agent;

class CongeService {

    // Un jour est ouvrable si : lun-sam ET pas férié
    public function estOuvrable(Carbon $date): bool {
        if ($date->dayOfWeek === Carbon::SUNDAY) return false;
        return !JourFerie::estFerie($date);
    }

    // Calcule la date de reprise automatiquement
    // Règle : cessation vendredi → décompte démarre lundi
    public function calculerDateReprise(Carbon $dateCessation, int $joursOuvrables): Carbon {
        $debut = $dateCessation->copy()->addDay();
        if ($dateCessation->dayOfWeek === Carbon::FRIDAY) {
            $debut = $dateCessation->copy()->next(Carbon::MONDAY);
        }

        $comptes = 0;
        $current = $debut->copy();
        while ($comptes < $joursOuvrables) {
            if ($this->estOuvrable($current)) $comptes++;
            if ($comptes < $joursOuvrables) $current->addDay();
        }

        // Reprise = premier jour ouvrable après le dernier jour de congé
        $reprise = $current->copy()->addDay();
        while (!$this->estOuvrable($reprise)) $reprise->addDay();

        return $reprise;
    }

    // Vérifie que l'agent a assez de jours disponibles
    public function verifierDroits(Agent $agent, int $jours, int $annee = null): array {
        $restants = $agent->joursRestants($annee ?? now()->year);
        if ($jours > $restants) {
            return [
                'valide'  => false,
                'message' => "L'agent n'a que {$restants} jours disponibles. Demande de {$jours} jours impossible.",
            ];
        }
        return ['valide' => true, 'message' => 'OK'];
    }
}
