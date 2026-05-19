<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Agent;

class AgentSeeder extends Seeder {
    public function run(): void {
        $agents = [
            [
                'nom'=>'Diallo','prenom'=>'Fatou',
                'matricule_solde'=>'SOL-00142',
                'lieu_affectation'=>'DRH',
                'type_affectation'=>'direction',
                'date_prise_service'=>'2020-01-15',
                'type_contrat'=>'titulaire',
                'genre'=>'femme',
                'nombre_enfants'=>2,
                'conges_annee_precedente'=>14,
            ],
            [
                'nom'=>'Ndiaye','prenom'=>'Moussa',
                'matricule_solde'=>'SOL-00089',
                'lieu_affectation'=>'UFR Sciences',
                'type_affectation'=>'ufr',
                'date_prise_service'=>'2018-09-01',
                'type_contrat'=>'titulaire',
                'genre'=>'homme',
                'nombre_enfants'=>0,
                'conges_annee_precedente'=>24,
            ],
            [
                'nom'=>'Sow','prenom'=>'Aminata',
                'matricule_solde'=>'SOL-00201',
                'lieu_affectation'=>'Rectorat',
                'type_affectation'=>'rectorat',
                'date_prise_service'=>'2022-03-10',
                'type_contrat'=>'titulaire',
                'genre'=>'femme',
                'nombre_enfants'=>1,
                'conges_annee_precedente'=>0,
            ],
            [
                'nom'=>'Ba','prenom'=>'Ibrahima',
                'matricule_solde'=>'SOL-00055',
                'lieu_affectation'=>'DAF',
                'type_affectation'=>'direction',
                'date_prise_service'=>'2015-06-01',
                'type_contrat'=>'titulaire',
                'genre'=>'homme',
                'nombre_enfants'=>0,
                'conges_annee_precedente'=>32,
            ],
        ];

        foreach ($agents as $a) {
            Agent::firstOrCreate(['matricule_solde' => $a['matricule_solde']], $a);
        }
    }
}
