<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Agent extends Model {
    use SoftDeletes;

    protected $fillable = [
        'nom','prenom','matricule_solde','lieu_affectation','type_affectation',
        'date_prise_service','type_contrat','genre','nombre_enfants',
        'conges_annee_precedente','actif',
    ];
    protected $casts = ['date_prise_service' => 'date', 'actif' => 'boolean'];

    public function conges()   { return $this->hasMany(Conge::class); }
    public function absences() { return $this->hasMany(Absence::class); }

    public function getNomCompletAttribute(): string {
        return "{$this->prenom} {$this->nom}";
    }

    public function joursAcquisAnneeN(int $annee = null): int {
        $annee = $annee ?? now()->year;
        $mois  = $this->date_prise_service->diffInMonths(now());
        if ($mois < 12) return 0;
        $moisDansAnnee = $this->date_prise_service->year < $annee ? 12
            : 12 - $this->date_prise_service->month + 1;
        return min(24, $moisDansAnnee * 2);
    }

    public function joursEnfants(): int {
        return $this->genre === 'femme' ? $this->nombre_enfants : 0;
    }

    public function totalAbsencesDeductibles(int $annee = null): int {
        return $this->absences()
            ->where('annee', $annee ?? now()->year)
            ->where('deductible', true)
            ->sum('nombre_jours');
    }

    public function totalCongesPris(int $annee = null): int {
        return $this->conges()
            ->where('annee', $annee ?? now()->year)
            ->whereIn('statut', ['approuve','en_cours','termine'])
            ->whereIn('type_conge', ['normal','exceptionnel_deductible'])
            ->sum('jours_ouvrables_demandes');
    }

    public function joursCongesDus(int $annee = null): int {
        $annee = $annee ?? now()->year;
        $total = $this->conges_annee_precedente
               + $this->joursAcquisAnneeN($annee)
               + $this->joursEnfants()
               - $this->totalAbsencesDeductibles($annee);
        return min(72, max(0, $total));
    }

    public function joursRestants(int $annee = null): int {
        $annee = $annee ?? now()->year;
        return max(0, $this->joursCongesDus($annee) - $this->totalCongesPris($annee));
    }
}
