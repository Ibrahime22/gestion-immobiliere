<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\Contract;
use App\Models\Payment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===== UTILISATEUR ADMIN =====
        $admin = User::create([
            'name'     => 'Administrateur',
            'email'    => 'admin@immobilier.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
            'phone'    => '514-555-0100',
        ]);

        // ===== PROPRIÉTÉS =====
        $properties = [
            [
                'title' => 'Appartement moderne centre-ville',
                'type' => 'appartement',
                'description' => 'Bel appartement lumineux proche de toutes commodités, rénové en 2023.',
                'address' => '123 Rue Principale',
                'city' => 'Gatineau',
                'postal_code' => 'J8X 1A1',
                'surface' => 75.5,
                'rooms' => 4,
                'bedrooms' => 2,
                'bathrooms' => 1,
                'floor' => 3,
                'price' => 285000,
                'rent_amount' => 1450,
                'status' => 'loué',
                'has_parking' => true,
                'has_elevator' => true,
                'is_furnished' => false,
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Maison familiale avec jardin',
                'type' => 'maison',
                'description' => 'Grande maison familiale avec jardin privatif, garage double et sous-sol fini.',
                'address' => '45 Avenue des Érables',
                'city' => 'Gatineau',
                'postal_code' => 'J9A 2B3',
                'surface' => 180,
                'rooms' => 7,
                'bedrooms' => 4,
                'bathrooms' => 2,
                'floor' => 0,
                'price' => 520000,
                'rent_amount' => 2200,
                'status' => 'disponible',
                'has_parking' => true,
                'has_elevator' => false,
                'is_furnished' => false,
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Studio étudiant proche université',
                'type' => 'studio',
                'description' => 'Studio compact et fonctionnel, idéal pour étudiant, à 5 minutes du campus.',
                'address' => '78 Rue de l\'Université',
                'city' => 'Ottawa',
                'postal_code' => 'K1N 6N5',
                'surface' => 28,
                'rooms' => 1,
                'bedrooms' => 1,
                'bathrooms' => 1,
                'floor' => 5,
                'price' => 145000,
                'rent_amount' => 850,
                'status' => 'loué',
                'has_parking' => false,
                'has_elevator' => true,
                'is_furnished' => true,
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Villa de luxe avec piscine',
                'type' => 'villa',
                'description' => 'Magnifique villa contemporaine avec piscine chauffée et vue panoramique.',
                'address' => '12 Chemin du Lac',
                'city' => 'Chelsea',
                'postal_code' => 'J9B 1L1',
                'surface' => 320,
                'rooms' => 9,
                'bedrooms' => 5,
                'bathrooms' => 3,
                'floor' => 0,
                'price' => 950000,
                'rent_amount' => 3800,
                'status' => 'disponible',
                'has_parking' => true,
                'has_elevator' => false,
                'is_furnished' => true,
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Local commercial avenue principale',
                'type' => 'commerce',
                'description' => 'Local commercial à fort passage, vitrine sur rue, idéal commerce de détail.',
                'address' => '200 Boulevard Saint-Joseph',
                'city' => 'Gatineau',
                'postal_code' => 'J8Y 3X4',
                'surface' => 95,
                'rooms' => 2,
                'bedrooms' => null,
                'bathrooms' => 1,
                'floor' => 0,
                'price' => 310000,
                'rent_amount' => 1900,
                'status' => 'maintenance',
                'has_parking' => true,
                'has_elevator' => false,
                'is_furnished' => false,
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Bureau open-space climatisé',
                'type' => 'bureau',
                'description' => 'Espace de bureau moderne et climatisé, parfait pour startup ou PME.',
                'address' => '500 Rue Wellington',
                'city' => 'Ottawa',
                'postal_code' => 'K1A 0A1',
                'surface' => 120,
                'rooms' => 3,
                'bedrooms' => null,
                'bathrooms' => 2,
                'floor' => 8,
                'price' => 410000,
                'rent_amount' => 2400,
                'status' => 'disponible',
                'has_parking' => true,
                'has_elevator' => true,
                'is_furnished' => false,
                'user_id' => $admin->id,
            ],
        ];

        $createdProperties = [];
        foreach ($properties as $propertyData) {
            $createdProperties[] = Property::create($propertyData);
        }

        // ===== LOCATAIRES =====
        $tenants = [
            [
                'first_name' => 'Marie',
                'last_name' => 'Tremblay',
                'email' => 'marie.tremblay@example.com',
                'phone' => '514-555-0111',
                'cin' => 'CA1234567',
                'birth_date' => '1990-03-15',
                'address' => '15 Rue Sherbrooke, Gatineau',
                'profession' => 'Infirmière',
                'monthly_income' => 4200,
            ],
            [
                'first_name' => 'Jean',
                'last_name' => 'Bouchard',
                'email' => 'jean.bouchard@example.com',
                'phone' => '514-555-0122',
                'cin' => 'CA2345678',
                'birth_date' => '1985-07-22',
                'address' => '22 Avenue Laurier, Ottawa',
                'profession' => 'Ingénieur logiciel',
                'monthly_income' => 6500,
            ],
            [
                'first_name' => 'Sophie',
                'last_name' => 'Lavoie',
                'email' => 'sophie.lavoie@example.com',
                'phone' => '514-555-0133',
                'cin' => 'CA3456789',
                'birth_date' => '1998-11-08',
                'address' => '8 Rue Notre-Dame, Gatineau',
                'profession' => 'Étudiante',
                'monthly_income' => 1200,
            ],
        ];

        $createdTenants = [];
        foreach ($tenants as $tenantData) {
            $createdTenants[] = Tenant::create($tenantData);
        }

        // ===== CONTRATS =====
        // Contrat 1 : Appartement centre-ville <-> Marie Tremblay
        $contract1 = Contract::create([
            'property_id' => $createdProperties[0]->id,
            'tenant_id' => $createdTenants[0]->id,
            'start_date' => Carbon::now()->subMonths(8),
            'end_date' => Carbon::now()->addMonths(4),
            'rent_amount' => 1450,
            'deposit_amount' => 1450,
            'payment_day' => 1,
            'status' => 'actif',
            'terms' => 'Animaux non autorisés. Charges incluses.',
        ]);

        // Contrat 2 : Studio étudiant <-> Sophie Lavoie
        $contract2 = Contract::create([
            'property_id' => $createdProperties[2]->id,
            'tenant_id' => $createdTenants[2]->id,
            'start_date' => Carbon::now()->subMonths(3),
            'end_date' => Carbon::now()->addMonths(9),
            'rent_amount' => 850,
            'deposit_amount' => 850,
            'payment_day' => 5,
            'status' => 'actif',
            'terms' => 'Bail étudiant, renouvelable annuellement.',
        ]);

        // ===== PAIEMENTS pour Contrat 1 =====
        for ($i = 8; $i >= 0; $i--) {
            $dueDate = Carbon::now()->subMonths($i)->day(1);
            $isPast = $dueDate->isPast();

            Payment::create([
                'contract_id' => $contract1->id,
                'amount' => 1450,
                'due_date' => $dueDate,
                'paid_date' => $isPast ? $dueDate->copy()->addDays(rand(0, 3)) : null,
                'status' => $isPast ? 'payé' : 'en_attente',
                'payment_method' => $isPast ? ['virement', 'chèque'][rand(0, 1)] : null,
            ]);
        }

        // Un paiement en retard pour rendre le dashboard intéressant
        Payment::create([
            'contract_id' => $contract1->id,
            'amount' => 1450,
            'due_date' => Carbon::now()->subDays(5),
            'paid_date' => null,
            'status' => 'retard',
        ]);

        // ===== PAIEMENTS pour Contrat 2 =====
        for ($i = 3; $i >= 0; $i--) {
            $dueDate = Carbon::now()->subMonths($i)->day(5);
            $isPast = $dueDate->isPast();

            Payment::create([
                'contract_id' => $contract2->id,
                'amount' => 850,
                'due_date' => $dueDate,
                'paid_date' => $isPast ? $dueDate->copy()->addDay() : null,
                'status' => $isPast ? 'payé' : 'en_attente',
                'payment_method' => $isPast ? 'virement' : null,
            ]);
        }

        // Prochaine échéance à venir (pour le dashboard "paiements urgents")
        Payment::create([
            'contract_id' => $contract2->id,
            'amount' => 850,
            'due_date' => Carbon::now()->addDays(3),
            'status' => 'en_attente',
        ]);

        $this->command->info('Base de données initialisée avec succès !');
        $this->command->info('Connexion: admin@immobilier.com / password');
    }
}
