<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Absence extends Model {
    use SoftDeletes;

    protected $fillable = [
        'agent_id','annee','date_absence','nombre_jours',
        'type_absence','deductible','reference_autorisation','observations',
    ];
    protected $casts = ['date_absence' => 'date', 'deductible' => 'boolean'];

    const NON_DEDUCTIBLES = ['mariage','bapteme','deces_proche'];

    protected static function booted() {
        static::creating(function (Absence $a) {
            $a->deductible = !in_array($a->type_absence, self::NON_DEDUCTIBLES);
        });
    }

    public function agent() { return $this->belongsTo(Agent::class); }

    public function getLabelTypeAttribute(): string {
        return match($this->type_absence) {
            'ordinaire'    => 'Autorisation ordinaire',
            'mariage'      => 'Mariage (non déduite)',
            'bapteme'      => 'Baptême (non déduite)',
            'deces_proche' => 'Décès d\'un proche (non déduite)',
            'maladie'      => 'Maladie',
            'autre'        => 'Autre',
            default        => 'Inconnue',
        };
    }
}
