<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JourFerie;

class JoursFeriesSeeder extends Seeder {
    public function run(): void {
        $feries = [
            ['date'=>'2025-01-01','designation'=>'Jour de l\'An','type'=>'national','annee'=>2025],
            ['date'=>'2025-01-20','designation'=>'Gamou (Maouloud)','type'=>'religieux','annee'=>2025],
            ['date'=>'2025-04-04','designation'=>'Fête de l\'Indépendance','type'=>'national','annee'=>2025],
            ['date'=>'2025-04-18','designation'=>'Vendredi Saint','type'=>'religieux','annee'=>2025],
            ['date'=>'2025-04-21','designation'=>'Lundi de Pâques','type'=>'religieux','annee'=>2025],
            ['date'=>'2025-05-01','designation'=>'Fête du Travail','type'=>'national','annee'=>2025],
            ['date'=>'2025-05-29','designation'=>'Ascension','type'=>'religieux','annee'=>2025],
            ['date'=>'2025-06-06','designation'=>'Korité (Aïd el Fitr)','type'=>'religieux','annee'=>2025],
            ['date'=>'2025-06-09','designation'=>'Lundi de Pentecôte','type'=>'religieux','annee'=>2025],
            ['date'=>'2025-08-13','designation'=>'Tabaski (Aïd el Kébir)','type'=>'religieux','annee'=>2025],
            ['date'=>'2025-08-15','designation'=>'Assomption','type'=>'religieux','annee'=>2025],
            ['date'=>'2025-11-01','designation'=>'Toussaint','type'=>'religieux','annee'=>2025],
            ['date'=>'2025-12-25','designation'=>'Noël','type'=>'religieux','annee'=>2025],
            ['date'=>'2026-01-01','designation'=>'Jour de l\'An','type'=>'national','annee'=>2026],
            ['date'=>'2026-04-04','designation'=>'Fête de l\'Indépendance','type'=>'national','annee'=>2026],
            ['date'=>'2026-05-01','designation'=>'Fête du Travail','type'=>'national','annee'=>2026],
            ['date'=>'2026-08-15','designation'=>'Assomption','type'=>'religieux','annee'=>2026],
            ['date'=>'2026-11-01','designation'=>'Toussaint','type'=>'religieux','annee'=>2026],
            ['date'=>'2026-12-25','designation'=>'Noël','type'=>'religieux','annee'=>2026],
        ];

        foreach ($feries as $f) {
            JourFerie::firstOrCreate(['date' => $f['date']], $f);
        }
    }
}
