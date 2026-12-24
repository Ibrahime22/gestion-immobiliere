package com.immobilier.service;

import com.immobilier.dto.PropertyDTO;
import com.immobilier.exception.ResourceNotFoundException;
import com.immobilier.model.User;import com.immobilier.model.Property;
import com.immobilier.repository.UserRepository;import com.immobilier.repository.PropertyRepository;
import org.springframework.security.core.context.SecurityContextHolder;import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;

import java.time.LocalDate;
import java.util.HashMap;
import java.util.List;
import java.util.Map;

@Service
@RequiredArgsConstructor
@Slf4j
@Transactional
public class PropertyService {

    private final PropertyRepository propertyRepository;
    private final UserRepository userRepository;
    /**
     * Récupérer toutes les propriétés avec filtres
     */
    @Transactional(readOnly = true)
    public Page<PropertyDTO.Response> findAll(
            String search,
            Property.PropertyType type,
            Property.PropertyStatus status,
            String city,
            Pageable pageable) {

        Page<Property> properties;

        if (search != null && !search.isBlank()) {
            properties = propertyRepository.searchProperties(search, pageable);
        } else {
            properties = propertyRepository.findWithFilters(type, status, city, pageable);
        }

        return properties.map(this::toResponseDTO);
    }

    /**
     * Trouver une propriété par ID
     */
    @Transactional(readOnly = true)
    public PropertyDTO.Response findById(Long id) {
        Property property = propertyRepository.findById(id)
                .orElseThrow(() -> new ResourceNotFoundException("Propriété non trouvée avec l'ID: " + id));
        return toResponseDTO(property);
    }

    /**
     * Créer une nouvelle propriété
     */
    public PropertyDTO.Response create(PropertyDTO.Request dto) {
        Property property = new Property();
        mapDTOToEntity(dto, property);
        property.setReference(generateReference());
        property.setOwner(getCurrentUser());
        Property saved = propertyRepository.save(property);
        log.info("Propriété créée: {} - {}", saved.getReference(), saved.getTitle());
        return toResponseDTO(saved);
    }

    /**
     * Mettre à jour une propriété
     */
    public PropertyDTO.Response update(Long id, PropertyDTO.Request dto) {
        Property property = propertyRepository.findById(id)
                .orElseThrow(() -> new ResourceNotFoundException("Propriété non trouvée avec l'ID: " + id));

        mapDTOToEntity(dto, property);
        Property updated = propertyRepository.save(property);
        log.info("Propriété mise à jour: {}", updated.getReference());
        return toResponseDTO(updated);
    }

    /**
     * Supprimer une propriété (soft delete)
     */
    public void delete(Long id) {
        Property property = propertyRepository.findById(id)
                .orElseThrow(() -> new ResourceNotFoundException("Propriété non trouvée avec l'ID: " + id));

        // Vérifier pas de contrat actif
        boolean hasActiveContract = property.getContracts() != null &&
                property.getContracts().stream()
                        .anyMatch(c -> c.getStatus().equals("actif"));

        if (hasActiveContract) {
            throw new IllegalStateException("Impossible de supprimer une propriété avec un contrat actif");
        }

        property.setDeletedAt(java.time.LocalDateTime.now());
        propertyRepository.save(property);
        log.info("Propriété supprimée (soft delete): {}", property.getReference());
    }

    /**
     * Statistiques du tableau de bord
     */
    @Transactional(readOnly = true)
    public Map<String, Object> getStats() {
        Map<String, Object> stats = new HashMap<>();
        List<Object[]> statusCounts = propertyRepository.countByStatus();
        List<Object[]> typeCounts = propertyRepository.countByType();

        long total = 0;
        Map<String, Long> byStatus = new HashMap<>();
        for (Object[] row : statusCounts) {
            String key = ((Property.PropertyStatus) row[0]).name().toLowerCase();
            long count = (Long) row[1];
            byStatus.put(key, count);
            total += count;
        }

        Map<String, Long> byType = new HashMap<>();
        for (Object[] row : typeCounts) {
            byType.put(((Property.PropertyType) row[0]).name().toLowerCase(), (Long) row[1]);
        }

        stats.put("total", total);
        stats.put("byStatus", byStatus);
        stats.put("byType", byType);
        return stats;
    }

    // ========== PRIVATE HELPERS ==========

    private User getCurrentUser() {
        String email = SecurityContextHolder.getContext().getAuthentication().getName();
        return userRepository.findByEmail(email).orElseThrow(() -> new ResourceNotFoundException("Utilisateur non trouve"));
    }    private void mapDTOToEntity(PropertyDTO.Request dto, Property property) {
        property.setTitle(dto.getTitle());
        property.setType(dto.getType());
        property.setDescription(dto.getDescription());
        property.setAddress(dto.getAddress());
        property.setCity(dto.getCity());
        property.setPostalCode(dto.getPostalCode());
        property.setCountry(dto.getCountry() != null ? dto.getCountry() : "Canada");
        property.setSurface(dto.getSurface());
        property.setRooms(dto.getRooms());
        property.setBedrooms(dto.getBedrooms());
        property.setBathrooms(dto.getBathrooms());
        property.setFloor(dto.getFloor());
        property.setPrice(dto.getPrice());
        property.setRentAmount(dto.getRentAmount());
        property.setStatus(dto.getStatus() != null ? dto.getStatus() : Property.PropertyStatus.disponible);
        property.setHasParking(dto.getHasParking() != null ? dto.getHasParking() : false);
        property.setHasElevator(dto.getHasElevator() != null ? dto.getHasElevator() : false);
        property.setIsFurnished(dto.getIsFurnished() != null ? dto.getIsFurnished() : false);
    }

    private PropertyDTO.Response toResponseDTO(Property p) {
        return PropertyDTO.Response.builder()
                .id(p.getId())
                .reference(p.getReference())
                .title(p.getTitle())
                .type(p.getType())
                .description(p.getDescription())
                .address(p.getAddress())
                .city(p.getCity())
                .postalCode(p.getPostalCode())
                .country(p.getCountry())
                .surface(p.getSurface())
                .rooms(p.getRooms())
                .bedrooms(p.getBedrooms())
                .bathrooms(p.getBathrooms())
                .floor(p.getFloor())
                .price(p.getPrice())
                .rentAmount(p.getRentAmount())
                .status(p.getStatus())
                .hasParking(p.getHasParking())
                .hasElevator(p.getHasElevator())
                .isFurnished(p.getIsFurnished())
                .imagePath(p.getImagePath())
                .ownerName(p.getOwner() != null ? p.getOwner().getName() : null)
                .createdAt(p.getCreatedAt())
                .updatedAt(p.getUpdatedAt())
                .build();
    }

    private String generateReference() {
        String year = String.valueOf(LocalDate.now().getYear());
        String pattern = "REF-" + year + "-%";
        List<String> existing = propertyRepository.findLastReferenceByYear(pattern);
        int next = existing.isEmpty() ? 1 :
                Integer.parseInt(existing.get(0).split("-")[2]) + 1;
        return String.format("REF-%s-%04d", year, next);
    }
}
