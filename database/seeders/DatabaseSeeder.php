<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        // Compte Admin
        User::firstOrCreate(['email' => 'admin@universite.sn'], [
            'name'     => 'Administrateur RH',
            'password' => bcrypt('Admin@2025'),
            'role'     => 'admin',
        ]);

        // Compte Gestionnaire
        User::firstOrCreate(['email' => 'gestionnaire@universite.sn'], [
            'name'     => 'Gestionnaire RH',
            'password' => bcrypt('Gest@2025'),
            'role'     => 'gestionnaire',
        ]);

        $this->call([
            JoursFeriesSeeder::class,
            AgentSeeder::class,
        ]);
    }
}
