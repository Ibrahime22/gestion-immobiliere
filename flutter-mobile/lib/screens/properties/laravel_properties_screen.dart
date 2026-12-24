import 'package:flutter/material.dart';
import '../../services/laravel_api_service.dart';

class LaravelPropertiesScreen extends StatefulWidget {
  const LaravelPropertiesScreen({super.key});

  @override
  State<LaravelPropertiesScreen> createState() => _LaravelPropertiesScreenState();
}

class _LaravelPropertiesScreenState extends State<LaravelPropertiesScreen> {
  List<dynamic> _properties = [];
  bool _loading = true;
  String? _error;

  @override
  void initState() {
    super.initState();
    _loadData();
  }

  Future<void> _loadData() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      // Connexion automatique avec le compte admin pour la démo
      await LaravelApiService.login('admin@immobilier.com', 'password');
      final properties = await LaravelApiService.getProperties();
      setState(() {
        _properties = properties;
        _loading = false;
      });
    } catch (e) {
      setState(() {
        _error = e.toString();
        _loading = false;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Propriétés (via Laravel API)'),
        backgroundColor: const Color(0xFF1A3C5E),
        foregroundColor: Colors.white,
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : _error != null
              ? Center(child: Text('Erreur: $_error'))
              : RefreshIndicator(
                  onRefresh: _loadData,
                  child: ListView.builder(

                    itemCount: _properties.length,
                    itemBuilder: (context, index) {
                      final p = _properties[index];
                      return Card(
                        margin: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                        child: ListTile(
                          leading: const Icon(Icons.home_work, color: Color(0xFF1A3C5E)),
                          title: Text(p['title'] ?? ''),
                          subtitle: Text(p['city'] + ' - ' + p['type'] + ' - ' + p['status']),
                          trailing: Text(p['rent_amount'].toString() + ' \$'),
                        ),
                      );
                    },
                  ),
                ),
    );
  }
}
