<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        // Créer l'admin par défaut
        User::firstOrCreate(['email' => 'admin@universite.sn'], [
            'name'     => 'Administrateur RH',
            'password' => bcrypt('Admin@2025'),
        ]);

        $this->call([
            JoursFeriesSeeder::class,
            AgentSeeder::class,
        ]);
    }
}
