package com.immobilier.repository;

import com.immobilier.model.Property;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface PropertyRepository extends JpaRepository<Property, Long> {

    // Trouver par référence
    Optional<Property> findByReference(String reference);

    // Trouver par statut
    List<Property> findByStatus(Property.PropertyStatus status);

    // Trouver par ville
    List<Property> findByCity(String city);

    // Trouver par type
    List<Property> findByType(Property.PropertyType type);

    // Recherche full-text
    @Query("SELECT p FROM Property p WHERE p.deletedAt IS NULL AND " +
           "(LOWER(p.title) LIKE LOWER(CONCAT('%', :search, '%')) OR " +
           "LOWER(p.reference) LIKE LOWER(CONCAT('%', :search, '%')) OR " +
           "LOWER(p.city) LIKE LOWER(CONCAT('%', :search, '%')) OR " +
           "LOWER(p.address) LIKE LOWER(CONCAT('%', :search, '%')))")
    Page<Property> searchProperties(@Param("search") String search, Pageable pageable);

    // Filtres combinés
    @Query("SELECT p FROM Property p WHERE p.deletedAt IS NULL " +
           "AND (:type IS NULL OR p.type = :type) " +
           "AND (:status IS NULL OR p.status = :status) " +
           "AND (:city IS NULL OR LOWER(p.city) = LOWER(:city))")
    Page<Property> findWithFilters(
            @Param("type") Property.PropertyType type,
            @Param("status") Property.PropertyStatus status,
            @Param("city") String city,
            Pageable pageable);

    // Stats par statut
    @Query("SELECT p.status, COUNT(p) FROM Property p WHERE p.deletedAt IS NULL GROUP BY p.status")
    List<Object[]> countByStatus();

    // Stats par type
    @Query("SELECT p.type, COUNT(p) FROM Property p WHERE p.deletedAt IS NULL GROUP BY p.type")
    List<Object[]> countByType();

    // Dernière référence pour auto-incrémentation
    @Query("SELECT p.reference FROM Property p WHERE p.reference LIKE :pattern ORDER BY p.id DESC")
    List<String> findLastReferenceByYear(@Param("pattern") String pattern);
}
