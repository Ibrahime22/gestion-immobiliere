// lib/models/property.dart

class Property {
  final int? id;
  final String? reference;
  final String title;
  final String type;
  final String? description;
  final String address;
  final String city;
  final String? postalCode;
  final String? country;
  final double surface;
  final int? rooms;
  final int? bedrooms;
  final int? bathrooms;
  final int? floor;
  final double price;
  final double rentAmount;
  final String status;
  final bool hasParking;
  final bool hasElevator;
  final bool isFurnished;
  final String? imagePath;
  final String? ownerName;
  final DateTime? createdAt;
  final DateTime? updatedAt;

  const Property({
    this.id,
    this.reference,
    required this.title,
    required this.type,
    this.description,
    required this.address,
    required this.city,
    this.postalCode,
    this.country = 'Canada',
    required this.surface,
    this.rooms,
    this.bedrooms,
    this.bathrooms,
    this.floor,
    required this.price,
    required this.rentAmount,
    this.status = 'disponible',
    this.hasParking = false,
    this.hasElevator = false,
    this.isFurnished = false,
    this.imagePath,
    this.ownerName,
    this.createdAt,
    this.updatedAt,
  });

  factory Property.fromJson(Map<String, dynamic> json) {
    return Property(
      id: json['id'],
      reference: json['reference'],
      title: json['title'] ?? '',
      type: (json['type'] ?? 'APPARTEMENT').toString().toLowerCase(),
      description: json['description'],
      address: json['address'] ?? '',
      city: json['city'] ?? '',
      postalCode: json['postalCode'],
      country: json['country'] ?? 'Canada',
      surface: (json['surface'] ?? 0).toDouble(),
      rooms: json['rooms'],
      bedrooms: json['bedrooms'],
      bathrooms: json['bathrooms'],
      floor: json['floor'],
      price: (json['price'] ?? 0).toDouble(),
      rentAmount: (json['rentAmount'] ?? 0).toDouble(),
      status: (json['status'] ?? 'DISPONIBLE').toString().toLowerCase(),
      hasParking: json['hasParking'] ?? false,
      hasElevator: json['hasElevator'] ?? false,
      isFurnished: json['isFurnished'] ?? false,
      imagePath: json['imagePath'],
      ownerName: json['ownerName'],
      createdAt: json['createdAt'] != null
          ? DateTime.parse(json['createdAt'])
          : null,
      updatedAt: json['updatedAt'] != null
          ? DateTime.parse(json['updatedAt'])
          : null,
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'title': title,
      'type': type.toLowerCase(),
      'description': description,
      'address': address,
      'city': city,
      'postalCode': postalCode,
      'country': country,
      'surface': surface,
      'rooms': rooms,
      'bedrooms': bedrooms,
      'bathrooms': bathrooms,
      'floor': floor,
      'price': price,
      'rentAmount': rentAmount,
      'status': status.toLowerCase(),
      'hasParking': hasParking,
      'hasElevator': hasElevator,
      'isFurnished': isFurnished,
    };
  }

  Property copyWith({
    int? id,
    String? reference,
    String? title,
    String? type,
    String? description,
    String? address,
    String? city,
    String? postalCode,
    double? surface,
    int? rooms,
    double? price,
    double? rentAmount,
    String? status,
    bool? hasParking,
    bool? hasElevator,
    bool? isFurnished,
  }) {
    return Property(
      id: id ?? this.id,
      reference: reference ?? this.reference,
      title: title ?? this.title,
      type: type ?? this.type,
      description: description ?? this.description,
      address: address ?? this.address,
      city: city ?? this.city,
      postalCode: postalCode ?? this.postalCode,
      surface: surface ?? this.surface,
      rooms: rooms ?? this.rooms,
      price: price ?? this.price,
      rentAmount: rentAmount ?? this.rentAmount,
      status: status ?? this.status,
      hasParking: hasParking ?? this.hasParking,
      hasElevator: hasElevator ?? this.hasElevator,
      isFurnished: isFurnished ?? this.isFurnished,
    );
  }

  // Helpers
  String get statusLabel {
    switch (status.toLowerCase()) {
      case 'disponible': return 'Disponible';
      case 'loue':
      case 'loué': return 'Loué';
      case 'maintenance': return 'Maintenance';
      case 'vendu': return 'Vendu';
      default: return status;
    }
  }

  String get typeLabel {
    switch (type.toLowerCase()) {
      case 'appartement': return 'Appartement';
      case 'maison': return 'Maison';
      case 'villa': return 'Villa';
      case 'studio': return 'Studio';
      case 'commerce': return 'Commerce';
      case 'bureau': return 'Bureau';
      case 'terrain': return 'Terrain';
      default: return type;
    }
  }
}

// Types de propriétés
const List<Map<String, String>> propertyTypes = [
  {'value': 'appartement', 'label': 'Appartement'},
  {'value': 'maison', 'label': 'Maison'},
  {'value': 'villa', 'label': 'Villa'},
  {'value': 'studio', 'label': 'Studio'},
  {'value': 'commerce', 'label': 'Commerce'},
  {'value': 'bureau', 'label': 'Bureau'},
  {'value': 'terrain', 'label': 'Terrain'},
];

const List<Map<String, String>> propertyStatuses = [
  {'value': 'disponible', 'label': 'Disponible'},
  {'value': 'loué', 'label': 'Loué'},
  {'value': 'maintenance', 'label': 'Maintenance'},
  {'value': 'vendu', 'label': 'Vendu'},
];
