package com.immobilier;

import org.springframework.boot.SpringApplication;
import org.springframework.boot.autoconfigure.SpringBootApplication;

/**
 * Application principale - Gestion Immobilière API
 * 
 * Auteur: Votre Nom
 * Version: 1.0.0
 * 
 * Points d'entrée API:
 *   - POST   /api/v1/auth/login          → Authentification
 *   - GET    /api/v1/properties          → Liste propriétés
 *   - POST   /api/v1/properties          → Créer propriété
 *   - GET    /api/v1/properties/{id}     → Détail propriété
 *   - PUT    /api/v1/properties/{id}     → Modifier propriété
 *   - DELETE /api/v1/properties/{id}     → Supprimer propriété
 *   - GET    /api/v1/tenants             → Liste locataires
 *   - GET    /api/v1/contracts           → Liste contrats
 *   - GET    /api/v1/payments            → Paiements
 */
@SpringBootApplication
public class ImmobilierApplication {
    public static void main(String[] args) {
        SpringApplication.run(ImmobilierApplication.class, args);
        System.out.println("\n╔══════════════════════════════════════════════╗");
        System.out.println("║   GESTION IMMOBILIÈRE - API Spring Boot      ║");
        System.out.println("║   Port: 8080                                  ║");
        System.out.println("║   URL: http://localhost:8080/api/v1           ║");
        System.out.println("╚══════════════════════════════════════════════╝\n");
    }
}
