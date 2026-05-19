<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Conge extends Model {
    use SoftDeletes;

    protected $fillable = [
        'agent_id','annee','jours_ouvrables_demandes','jours_enfants',
        'date_cessation_service','date_reprise_service',
        'type_conge','observations','statut','approuve_par','date_approbation',
    ];
    protected $casts = [
        'date_cessation_service' => 'date',
        'date_reprise_service'   => 'date',
        'date_approbation'       => 'datetime',
    ];

    public function agent()       { return $this->belongsTo(Agent::class); }
    public function approbateur() { return $this->belongsTo(User::class, 'approuve_par'); }

    public function getTotalJoursAttribute(): int {
        return $this->jours_ouvrables_demandes + $this->jours_enfants;
    }

    public function getStatutBadgeAttribute(): array {
        return match($this->statut) {
            'en_attente' => ['label' => 'En attente', 'class' => 'warning'],
            'approuve'   => ['label' => 'Approuvé',   'class' => 'success'],
            'refuse'     => ['label' => 'Refusé',     'class' => 'danger'],
            'en_cours'   => ['label' => 'En cours',   'class' => 'info'],
            'termine'    => ['label' => 'Terminé',    'class' => 'secondary'],
            default      => ['label' => 'Inconnu',    'class' => 'dark'],
        };
    }
}
