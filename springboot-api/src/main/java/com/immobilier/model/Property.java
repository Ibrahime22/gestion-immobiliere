package com.immobilier.model;

import jakarta.persistence.*;
import jakarta.validation.constraints.*;
import lombok.*;
import org.hibernate.annotations.CreationTimestamp;
import org.hibernate.annotations.UpdateTimestamp;

import java.math.BigDecimal;
import java.time.LocalDateTime;
import java.util.List;

/**
 * Entité Property - Table principale du système
 * Représente un bien immobilier
 */
@Entity
@Table(name = "properties")
@Data
@NoArgsConstructor
@AllArgsConstructor
@Builder
public class Property {

    @Id
    @GeneratedValue(strategy = GenerationType.IDENTITY)
    private Long id;

    @Column(unique = true, nullable = false, length = 20)
    private String reference;  // REF-2024-0001

    @NotBlank(message = "Le titre est obligatoire")
    @Size(max = 255)
    @Column(nullable = false)
    private String title;

    @NotNull(message = "Le type est obligatoire")
    @Enumerated(EnumType.STRING)
    @Column(nullable = false)
    private PropertyType type;

    @Column(columnDefinition = "TEXT")
    private String description;

    @NotBlank(message = "L'adresse est obligatoire")
    @Column(nullable = false)
    private String address;

    @NotBlank(message = "La ville est obligatoire")
    @Column(nullable = false)
    private String city;

    @Column(name = "postal_code", length = 10)
    private String postalCode;

    @Column(length = 100)
    private String country = "Canada";

    @NotNull(message = "La superficie est obligatoire")
    @DecimalMin(value = "0.0", inclusive = false)
    @Column(nullable = false, precision = 10, scale = 2)
    private BigDecimal surface;

    private Integer rooms;
    private Integer bedrooms;
    private Integer bathrooms;
    private Integer floor;

    @NotNull(message = "Le prix est obligatoire")
    @DecimalMin(value = "0.0")
    @Column(nullable = false, precision = 12, scale = 2)
    private BigDecimal price;

    @NotNull(message = "Le loyer mensuel est obligatoire")
    @DecimalMin(value = "0.0")
    @Column(name = "rent_amount", nullable = false, precision = 10, scale = 2)
    private BigDecimal rentAmount;

    @Enumerated(EnumType.STRING)
    @Column(nullable = false)
    private PropertyStatus status = PropertyStatus.disponible;

    @Column(name = "has_parking")
    private Boolean hasParking = false;

    @Column(name = "has_elevator")
    private Boolean hasElevator = false;

    @Column(name = "is_furnished")
    private Boolean isFurnished = false;

    @Column(name = "image")
    private String imagePath;

    @ManyToOne(fetch = FetchType.LAZY)
    @JoinColumn(name = "user_id")
    private User owner;

    @OneToMany(mappedBy = "property", cascade = CascadeType.ALL, fetch = FetchType.LAZY)
    private List<Contract> contracts;

    @CreationTimestamp
    @Column(name = "created_at", updatable = false)
    private LocalDateTime createdAt;

    @UpdateTimestamp
    @Column(name = "updated_at")
    private LocalDateTime updatedAt;

    @Column(name = "deleted_at")
    private LocalDateTime deletedAt;

    // Enums imbriqués
    public enum PropertyType {
        appartement, maison, villa, studio, commerce, bureau, terrain
    }

    public enum PropertyStatus {
        disponible, loué, maintenance, vendu
    }
}
