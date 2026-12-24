-- =====================================================
-- DONNÉES DE DÉMARRAGE - Gestion Immobilière
-- =====================================================
-- Ce fichier est optionnel. Spring Boot et Laravel
-- partagent la MÊME base de données MySQL "immobilier_db".
-- Exécutez d'abord les migrations Laravel
-- (php artisan migrate --seed) qui créent les tables
-- ET les données de démo.
--
-- Si vous préférez démarrer uniquement avec Spring Boot,
-- utilisez ce script après avoir laissé Hibernate créer
-- les tables (ddl-auto=update), puis exécutez ce script
-- manuellement dans MySQL Workbench / phpMyAdmin.
-- =====================================================

-- Utilisateur admin (mot de passe: "password" encodé en BCrypt)
INSERT INTO users (name, email, phone, role, password, created_at)
VALUES ('Administrateur', 'admin@immobilier.com', '514-555-0100', 'ADMIN',
        '$2a$10$EblZqNptyYvcLm/VYjpHpOIHnRJN16OL0i/EhrUUEMHPL1QjGSC.6', NOW())
ON DUPLICATE KEY UPDATE email = email;

-- Exemple de propriété
INSERT INTO properties (reference, title, type, description, address, city, postal_code, country,
                         surface, rooms, bedrooms, bathrooms, floor, price, rent_amount, status,
                         has_parking, has_elevator, is_furnished, user_id, created_at, updated_at)
VALUES ('REF-2026-0001', 'Appartement moderne centre-ville', 'APPARTEMENT',
        'Bel appartement lumineux proche de toutes commodités, rénové en 2023.',
        '123 Rue Principale', 'Gatineau', 'J8X 1A1', 'Canada',
        75.5, 4, 2, 1, 3, 285000.00, 1450.00, 'LOUE',
        1, 1, 0, 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE reference = reference;
