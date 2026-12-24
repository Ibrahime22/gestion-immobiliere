<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Table des utilisateurs (gestionnaires)
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->enum('role', ['admin', 'gestionnaire', 'comptable'])->default('gestionnaire');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
        // Table des propriétés (biens immobiliers) - TABLE CENTRALE
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique(); // REF-2024-001
            $table->string('title');
            $table->enum('type', ['appartement', 'maison', 'villa', 'studio', 'commerce', 'bureau', 'terrain']);
            $table->text('description')->nullable();
            $table->string('address');
            $table->string('city');
            $table->string('postal_code', 10);
            $table->string('country')->default('Canada');
            $table->decimal('surface', 10, 2); // m²
            $table->integer('rooms')->nullable();
            $table->integer('bedrooms')->nullable();
            $table->integer('bathrooms')->nullable();
            $table->integer('floor')->nullable();
            $table->decimal('price', 12, 2); // prix d'achat/valeur
            $table->decimal('rent_amount', 10, 2); // loyer mensuel
            $table->enum('status', ['disponible', 'loué', 'maintenance', 'vendu'])->default('disponible');
            $table->boolean('has_parking')->default(false);
            $table->boolean('has_elevator')->default(false);
            $table->boolean('is_furnished')->default(false);
            $table->string('image')->nullable();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // propriétaire
            $table->timestamps();
            $table->softDeletes();
        });

        // Table des locataires
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('phone', 20);
            $table->string('cin')->unique()->nullable(); // Carte identité
            $table->date('birth_date')->nullable();
            $table->string('address')->nullable();
            $table->string('profession')->nullable();
            $table->decimal('monthly_income', 10, 2)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // Table des contrats de location
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->string('contract_number')->unique();
            $table->foreignId('property_id')->constrained()->onDelete('cascade');
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('rent_amount', 10, 2);
            $table->decimal('deposit_amount', 10, 2); // caution
            $table->integer('payment_day')->default(1); // jour du mois pour paiement
            $table->enum('status', ['actif', 'terminé', 'résilié', 'en_attente'])->default('actif');
            $table->text('terms')->nullable(); // conditions spéciales
            $table->timestamps();
            $table->softDeletes();
        });

        // Table des paiements
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contract_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 10, 2);
            $table->date('due_date'); // date d'échéance
            $table->date('paid_date')->nullable();
            $table->enum('status', ['payé', 'en_attente', 'retard', 'partiel'])->default('en_attente');
            $table->enum('payment_method', ['virement', 'chèque', 'espèces', 'carte'])->nullable();
            $table->string('receipt_number')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('contracts');
        Schema::dropIfExists('tenants');
        Schema::dropIfExists('properties');
        Schema::dropIfExists('users');
    }
};
