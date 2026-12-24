// lib/services/api_service.dart

import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import '../models/property.dart';

class ApiService {
  // URL de base de l'API Spring Boot
  // static const String baseUrl = 'http://10.0.2.2:8080/api/v1'; // Android emulator
  static const String baseUrl = 'http://localhost:8080/api/v1'; // Web/Chrome
  // static const String baseUrl = 'http://192.168.1.x:8080/api/v1'; // Device réel

  static String? _token;

  // ===================== AUTH =====================

  static Future<Map<String, dynamic>> login(String email, String password) async {
    final response = await http.post(
      Uri.parse('$baseUrl/auth/login'),
      headers: {'Content-Type': 'application/json'},
      body: jsonEncode({'email': email, 'password': password}),
    );

    if (response.statusCode == 200) {
      final data = jsonDecode(response.body);
      _token = data['token'];
      // Sauvegarder le token
      final prefs = await SharedPreferences.getInstance();
      await prefs.setString('jwt_token', _token!);
      await prefs.setString('user_name', data['name'] ?? '');
      return data;
    } else {
      throw ApiException(_parseError(response));
    }
  }

  static Future<void> logout() async {
    _token = null;
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove('jwt_token');
    await prefs.remove('user_name');
  }

  static Future<void> loadToken() async {
    final prefs = await SharedPreferences.getInstance();
    _token = prefs.getString('jwt_token');
  }

  static bool get isAuthenticated => _token != null && _token!.isNotEmpty;

  // ===================== PROPERTIES CRUD =====================

  /// GET /api/v1/properties - Liste avec pagination et filtres
  static Future<Map<String, dynamic>> getProperties({
    int page = 0,
    int size = 10,
    String? search,
    String? type,
    String? status,
    String? city,
  }) async {
    final params = <String, String>{
      'page': page.toString(),
      'size': size.toString(),
      if (search != null && search.isNotEmpty) 'search': search,
      if (type != null && type.isNotEmpty) 'type': type.toLowerCase(),
      if (status != null && status.isNotEmpty) 'status': status.toLowerCase(),
      if (city != null && city.isNotEmpty) 'city': city,
    };

    final uri = Uri.parse('$baseUrl/properties').replace(queryParameters: params);
    final response = await http.get(uri, headers: _authHeaders);

    if (response.statusCode == 200) {
      final data = jsonDecode(utf8.decode(response.bodyBytes));
      return {
        'properties': (data['properties'] as List)
            .map((p) => Property.fromJson(p))
            .toList(),
        'totalItems': data['totalItems'],
        'totalPages': data['totalPages'],
        'currentPage': data['currentPage'],
        'hasNext': data['hasNext'],
      };
    } else {
      throw ApiException(_parseError(response));
    }
  }

  /// GET /api/v1/properties/{id} - Détail d'une propriété
  static Future<Property> getPropertyById(int id) async {
    final response = await http.get(
      Uri.parse('$baseUrl/properties/$id'),
      headers: _authHeaders,
    );

    if (response.statusCode == 200) {
      return Property.fromJson(jsonDecode(utf8.decode(response.bodyBytes)));
    } else {
      throw ApiException(_parseError(response));
    }
  }

  /// POST /api/v1/properties - Créer une propriété
  static Future<Property> createProperty(Property property) async {
    final response = await http.post(
      Uri.parse('$baseUrl/properties'),
      headers: _authHeaders,
      body: jsonEncode(property.toJson()),
    );

    if (response.statusCode == 201) {
      return Property.fromJson(jsonDecode(utf8.decode(response.bodyBytes)));
    } else {
      throw ApiException(_parseError(response));
    }
  }

  /// PUT /api/v1/properties/{id} - Modifier une propriété
  static Future<Property> updateProperty(int id, Property property) async {
    final response = await http.put(
      Uri.parse('$baseUrl/properties/$id'),
      headers: _authHeaders,
      body: jsonEncode(property.toJson()),
    );

    if (response.statusCode == 200) {
      return Property.fromJson(jsonDecode(utf8.decode(response.bodyBytes)));
    } else {
      throw ApiException(_parseError(response));
    }
  }

  /// DELETE /api/v1/properties/{id} - Supprimer une propriété
  static Future<void> deleteProperty(int id) async {
    final response = await http.delete(
      Uri.parse('$baseUrl/properties/$id'),
      headers: _authHeaders,
    );

    if (response.statusCode != 200 && response.statusCode != 204) {
      throw ApiException(_parseError(response));
    }
  }

  /// GET /api/v1/properties/stats - Statistiques
  static Future<Map<String, dynamic>> getPropertyStats() async {
    final response = await http.get(
      Uri.parse('$baseUrl/properties/stats'),
      headers: _authHeaders,
    );

    if (response.statusCode == 200) {
      return jsonDecode(utf8.decode(response.bodyBytes));
    } else {
      throw ApiException(_parseError(response));
    }
  }

  // ===================== PRIVATE HELPERS =====================

  static Map<String, String> get _authHeaders => {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
    if (_token != null) 'Authorization': 'Bearer $_token',
  };

  static String _parseError(http.Response response) {
    try {
      final body = jsonDecode(response.body);
      return body['message'] ?? 'Erreur ${response.statusCode}';
    } catch (_) {
      return 'Erreur serveur ${response.statusCode}';
    }
  }
}

class ApiException implements Exception {
  final String message;
  ApiException(this.message);

  @override
  String toString() => message;
}
