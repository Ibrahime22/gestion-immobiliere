package com.immobilier.controller;

import com.immobilier.dto.PropertyDTO;
import com.immobilier.model.Property;
import com.immobilier.service.PropertyService;
import jakarta.validation.Valid;
import lombok.RequiredArgsConstructor;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.HttpStatus;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.Map;

/**
 * Controller REST pour la gestion des propriétés
 * Base URL: /api/v1/properties
 */
@RestController
@RequestMapping("/api/v1/properties")
@RequiredArgsConstructor
@CrossOrigin(origins = "*")
public class PropertyController {

    private final PropertyService propertyService;

    /**
     * GET /api/v1/properties
     * Récupérer toutes les propriétés avec filtres et pagination
     */
    @GetMapping
    public ResponseEntity<Map<String, Object>> getAllProperties(
            @RequestParam(required = false) String search,
            @RequestParam(required = false) Property.PropertyType type,
            @RequestParam(required = false) Property.PropertyStatus status,
            @RequestParam(required = false) String city,
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "createdAt") String sortBy,
            @RequestParam(defaultValue = "desc") String sortDir) {

        Sort sort = sortDir.equalsIgnoreCase("asc")
                ? Sort.by(sortBy).ascending()
                : Sort.by(sortBy).descending();

        PageRequest pageable = PageRequest.of(page, size, sort);
        Page<PropertyDTO.Response> propertiesPage =
                propertyService.findAll(search, type, status, city, pageable);

        Map<String, Object> response = Map.of(
                "properties", propertiesPage.getContent(),
                "currentPage", propertiesPage.getNumber(),
                "totalItems", propertiesPage.getTotalElements(),
                "totalPages", propertiesPage.getTotalPages(),
                "hasNext", propertiesPage.hasNext(),
                "hasPrev", propertiesPage.hasPrevious()
        );

        return ResponseEntity.ok(response);
    }

    /**
     * GET /api/v1/properties/{id}
     * Récupérer une propriété par son ID
     */
    @GetMapping("/{id}")
    public ResponseEntity<PropertyDTO.Response> getPropertyById(@PathVariable Long id) {
        return ResponseEntity.ok(propertyService.findById(id));
    }

    /**
     * POST /api/v1/properties
     * Créer une nouvelle propriété
     */
    @PostMapping
    public ResponseEntity<PropertyDTO.Response> createProperty(
            @Valid @RequestBody PropertyDTO.Request dto) {
        PropertyDTO.Response created = propertyService.create(dto);
        return ResponseEntity.status(HttpStatus.CREATED).body(created);
    }

    /**
     * PUT /api/v1/properties/{id}
     * Mettre à jour une propriété
     */
    @PutMapping("/{id}")
    public ResponseEntity<PropertyDTO.Response> updateProperty(
            @PathVariable Long id,
            @Valid @RequestBody PropertyDTO.Request dto) {
        return ResponseEntity.ok(propertyService.update(id, dto));
    }

    /**
     * PATCH /api/v1/properties/{id}/status
     * Changer le statut d'une propriété
     */
    @PatchMapping("/{id}/status")
    public ResponseEntity<PropertyDTO.Response> updateStatus(
            @PathVariable Long id,
            @RequestBody Map<String, String> body) {
        Property.PropertyStatus newStatus = Property.PropertyStatus.valueOf(
                body.get("status"));
        PropertyDTO.Request dto = new PropertyDTO.Request();
        PropertyDTO.Response current = propertyService.findById(id);
        // ... map and update status
        return ResponseEntity.ok(propertyService.findById(id));
    }

    /**
     * DELETE /api/v1/properties/{id}
     * Supprimer une propriété (soft delete)
     */
    @DeleteMapping("/{id}")
    public ResponseEntity<Map<String, String>> deleteProperty(@PathVariable Long id) {
        propertyService.delete(id);
        return ResponseEntity.ok(Map.of(
                "message", "Propriété supprimée avec succès",
                "id", id.toString()
        ));
    }

    /**
     * GET /api/v1/properties/stats
     * Statistiques des propriétés
     */
    @GetMapping("/stats")
    public ResponseEntity<Map<String, Object>> getStats() {
        return ResponseEntity.ok(propertyService.getStats());
    }
}
