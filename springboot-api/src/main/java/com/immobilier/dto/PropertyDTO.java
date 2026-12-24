package com.immobilier.dto;

import com.immobilier.model.Property;
import jakarta.validation.constraints.*;
import lombok.*;

import java.math.BigDecimal;
import java.time.LocalDateTime;

/**
 * DTO pour Property - échanges API REST
 */
public class PropertyDTO {

    // DTO pour la création / mise à jour
    @Data
    @NoArgsConstructor
    @AllArgsConstructor
    public static class Request {

        @NotBlank(message = "Le titre est obligatoire")
        @Size(max = 255)
        private String title;

        @NotNull(message = "Le type est obligatoire")
        private Property.PropertyType type;

        private String description;

        @NotBlank(message = "L'adresse est obligatoire")
        private String address;

        @NotBlank(message = "La ville est obligatoire")
        private String city;

        private String postalCode;
        private String country = "Canada";

        @NotNull(message = "La superficie est obligatoire")
        @DecimalMin(value = "0.01", message = "La superficie doit être positive")
        private BigDecimal surface;

        private Integer rooms;
        private Integer bedrooms;
        private Integer bathrooms;
        private Integer floor;

        @NotNull(message = "Le prix est obligatoire")
        @DecimalMin(value = "0.0")
        private BigDecimal price;

        @NotNull(message = "Le loyer mensuel est obligatoire")
        @DecimalMin(value = "0.0")
        private BigDecimal rentAmount;

        private Property.PropertyStatus status = Property.PropertyStatus.disponible;

        private Boolean hasParking = false;
        private Boolean hasElevator = false;
        private Boolean isFurnished = false;
    }

    // DTO pour la réponse (lecture)
    @Data
    @NoArgsConstructor
    @AllArgsConstructor
    @Builder
    public static class Response {
        private Long id;
        private String reference;
        private String title;
        private Property.PropertyType type;
        private String description;
        private String address;
        private String city;
        private String postalCode;
        private String country;
        private BigDecimal surface;
        private Integer rooms;
        private Integer bedrooms;
        private Integer bathrooms;
        private Integer floor;
        private BigDecimal price;
        private BigDecimal rentAmount;
        private Property.PropertyStatus status;
        private Boolean hasParking;
        private Boolean hasElevator;
        private Boolean isFurnished;
        private String imagePath;
        private String ownerName;
        private LocalDateTime createdAt;
        private LocalDateTime updatedAt;
        private boolean hasActiveContract;
        private String tenantName; // locataire actif si loué
    }

    // DTO résumé pour les listes
    @Data
    @NoArgsConstructor
    @AllArgsConstructor
    @Builder
    public static class Summary {
        private Long id;
        private String reference;
        private String title;
        private Property.PropertyType type;
        private String city;
        private BigDecimal surface;
        private BigDecimal rentAmount;
        private Property.PropertyStatus status;
        private String imagePath;
    }
}
