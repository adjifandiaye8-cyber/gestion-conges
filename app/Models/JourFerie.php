<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class JourFerie extends Model {
    protected $table = 'jours_feries';
    protected $fillable = ['date','designation','type','annee'];
    protected $casts = ['date' => 'date'];

    public static function estFerie(Carbon $date): bool {
        return static::where('date', $date->toDateString())->exists();
    }
}
