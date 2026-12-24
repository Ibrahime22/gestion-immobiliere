import 'dart:convert';
import 'package:http/http.dart' as http;

class LaravelApiService {
  static const String baseUrl = 'http://localhost:8000/api';

  static String? _token;

  static void setToken(String token) {
    _token = token;
  }

  static Map<String, String> get _headers => {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        if (_token != null) 'Authorization': 'Bearer $_token',
      };

  // Connexion à l'API Laravel (Sanctum)
  static Future<Map<String, dynamic>> login(String email, String password) async {
    final response = await http.post(
      Uri.parse('$baseUrl/auth/login'),
      headers: _headers,
      body: jsonEncode({'email': email, 'password': password}),
    );

    if (response.statusCode == 200) {
      final data = jsonDecode(response.body);
      setToken(data['token']);
      return data;
    } else {
      throw Exception('Échec de connexion à l\'API Laravel');
    }
  }

  // Récupérer la liste des propriétés via Laravel
  static Future<List<dynamic>> getProperties() async {
    final response = await http.get(
      Uri.parse('$baseUrl/properties'),
      headers: _headers,
    );

    if (response.statusCode == 200) {
      final data = jsonDecode(response.body);
      return data['data']; // Laravel pagine sous la clé "data"
    } else {
      throw Exception('Erreur lors de la récupération des propriétés (Laravel)');
    }
  }

  static Future<void> logout() async {
    if (_token == null) return;
    await http.post(
      Uri.parse('$baseUrl/auth/logout'),
      headers: _headers,
    );
    _token = null;
  }
}
