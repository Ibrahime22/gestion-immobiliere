// lib/screens/properties/property_detail_screen.dart

import 'package:flutter/material.dart';
import '../../models/property.dart';
import '../../services/api_service.dart';
import 'property_form_screen.dart';

class PropertyDetailScreen extends StatefulWidget {
  final Property property;

  const PropertyDetailScreen({super.key, required this.property});

  @override
  State<PropertyDetailScreen> createState() => _PropertyDetailScreenState();
}

class _PropertyDetailScreenState extends State<PropertyDetailScreen> {
  late Property _property;
  bool _isLoading = false;

  @override
  void initState() {
    super.initState();
    _property = widget.property;
    _refresh();
  }

  Future<void> _refresh() async {
    if (_property.id == null) return;
    setState(() => _isLoading = true);
    try {
      final fresh = await ApiService.getPropertyById(_property.id!);
      if (mounted) setState(() => _property = fresh);
    } catch (_) {
      // garde les données actuelles en cas d'erreur
    } finally {
      if (mounted) setState(() => _isLoading = false);
    }
  }

  Color get _statusColor {
    switch (_property.status.toLowerCase()) {
      case 'disponible': return const Color(0xFF28a745);
      case 'loue':
      case 'loué': return const Color(0xFF007bff);
      case 'maintenance': return const Color(0xFFffc107);
      case 'vendu': return const Color(0xFF6c757d);
      default: return Colors.grey;
    }
  }

  Future<void> _delete() async {
    final confirmed = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        title: const Text('Confirmer la suppression'),
        content: Text('Supprimer "${_property.title}" ? Cette action est irréversible.'),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx, false), child: const Text('Annuler')),
          ElevatedButton(
            style: ElevatedButton.styleFrom(backgroundColor: Colors.red),
            onPressed: () => Navigator.pop(ctx, true),
            child: const Text('Supprimer'),
          ),
        ],
      ),
    );

    if (confirmed == true) {
      try {
        await ApiService.deleteProperty(_property.id!);
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(content: Text('Propriété supprimée'), backgroundColor: Colors.green),
          );
          Navigator.pop(context, true);
        }
      } on ApiException catch (e) {
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(content: Text(e.message), backgroundColor: Colors.red),
          );
        }
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFFf5f7fb),
      body: RefreshIndicator(
        onRefresh: _refresh,
        child: CustomScrollView(
          slivers: [
            // Header
            SliverAppBar(
              expandedHeight: 180,
              pinned: true,
              backgroundColor: const Color(0xFF1a3c5e),
              actions: [
                IconButton(
                  icon: const Icon(Icons.edit),
                  onPressed: () async {
                    final updated = await Navigator.push<bool>(
                      context,
                      MaterialPageRoute(builder: (_) => PropertyFormScreen(property: _property)),
                    );
                    if (updated == true) _refresh();
                  },
                ),
                IconButton(
                  icon: const Icon(Icons.delete),
                  onPressed: _delete,
                ),
              ],
              flexibleSpace: FlexibleSpaceBar(
                background: Container(
                  decoration: const BoxDecoration(
                    gradient: LinearGradient(
                      colors: [Color(0xFF1a3c5e), Color(0xFF2d6a9f)],
                      begin: Alignment.topLeft,
                      end: Alignment.bottomRight,
                    ),
                  ),
                  child: Center(
                    child: Icon(_typeIcon(_property.type),
                        size: 70, color: Colors.white.withOpacity(0.25)),
                  ),
                ),
                title: Text(
                  _property.title,
                  style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w600),
                ),
              ),
            ),

            SliverToBoxAdapter(
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.stretch,
                  children: [
                    if (_isLoading) const LinearProgressIndicator(),

                    // Référence + statut
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        if (_property.reference != null)
                          Container(
                            padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
                            decoration: BoxDecoration(
                              color: Colors.grey.shade200,
                              borderRadius: BorderRadius.circular(6),
                            ),
                            child: Text(
                              _property.reference!,
                              style: const TextStyle(fontFamily: 'monospace', fontSize: 13),
                            ),
                          ),
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 6),
                          decoration: BoxDecoration(
                            color: _statusColor.withOpacity(0.12),
                            borderRadius: BorderRadius.circular(20),
                          ),
                          child: Text(
                            _property.statusLabel,
                            style: TextStyle(color: _statusColor, fontWeight: FontWeight.w700),
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 16),

                    // Prix card
                    Container(
                      padding: const EdgeInsets.all(20),
                      decoration: BoxDecoration(
                        color: const Color(0xFF1a3c5e),
                        borderRadius: BorderRadius.circular(16),
                      ),
                      child: Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              const Text('Loyer mensuel',
                                  style: TextStyle(color: Colors.white70, fontSize: 13)),
                              Text(
                                '${_property.rentAmount.toStringAsFixed(0)} \$',
                                style: const TextStyle(
                                    color: Colors.white, fontSize: 28, fontWeight: FontWeight.w700),
                              ),
                            ],
                          ),
                          Column(
                            crossAxisAlignment: CrossAxisAlignment.end,
                            children: [
                              const Text('Valeur du bien',
                                  style: TextStyle(color: Colors.white70, fontSize: 13)),
                              Text(
                                '${_property.price.toStringAsFixed(0)} \$',
                                style: const TextStyle(
                                    color: Color(0xFFf0a500), fontSize: 18, fontWeight: FontWeight.w700),
                              ),
                            ],
                          ),
                        ],
                      ),
                    ),
                    const SizedBox(height: 16),

                    // Caractéristiques
                    _sectionTitle('Caractéristiques'),
                    Container(
                      padding: const EdgeInsets.all(16),
                      decoration: _cardDecoration(),
                      child: Wrap(
                        spacing: 12,
                        runSpacing: 12,
                        children: [
                          _featureItem(Icons.category, 'Type', _property.typeLabel),
                          _featureItem(Icons.square_foot, 'Surface', '${_property.surface} m²'),
                          if (_property.rooms != null)
                            _featureItem(Icons.door_front_door, 'Pièces', '${_property.rooms}'),
                          if (_property.bedrooms != null)
                            _featureItem(Icons.bed, 'Chambres', '${_property.bedrooms}'),
                          if (_property.bathrooms != null)
                            _featureItem(Icons.bathtub, 'SDB', '${_property.bathrooms}'),
                          if (_property.floor != null)
                            _featureItem(Icons.layers, 'Étage', '${_property.floor}'),
                        ],
                      ),
                    ),
                    const SizedBox(height: 16),

                    // Équipements
                    _sectionTitle('Équipements'),
                    Container(
                      padding: const EdgeInsets.all(16),
                      decoration: _cardDecoration(),
                      child: Row(
                        children: [
                          _amenityChip(Icons.local_parking, 'Parking', _property.hasParking),
                          const SizedBox(width: 8),
                          _amenityChip(Icons.elevator, 'Ascenseur', _property.hasElevator),
                          const SizedBox(width: 8),
                          _amenityChip(Icons.chair, 'Meublé', _property.isFurnished),
                        ],
                      ),
                    ),
                    const SizedBox(height: 16),

                    // Localisation
                    _sectionTitle('Localisation'),
                    Container(
                      padding: const EdgeInsets.all(16),
                      decoration: _cardDecoration(),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Row(
                            children: [
                              const Icon(Icons.location_on, color: Color(0xFF1a3c5e)),
                              const SizedBox(width: 10),
                              Expanded(
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    Text(_property.address,
                                        style: const TextStyle(fontWeight: FontWeight.w500)),
                                    Text(
                                      '${_property.city}${_property.postalCode != null && _property.postalCode!.isNotEmpty ? ', ${_property.postalCode}' : ''}',
                                      style: TextStyle(color: Colors.grey.shade600, fontSize: 13),
                                    ),
                                  ],
                                ),
                              ),
                            ],
                          ),
                        ],
                      ),
                    ),

                    if (_property.description != null && _property.description!.isNotEmpty) ...[
                      const SizedBox(height: 16),
                      _sectionTitle('Description'),
                      Container(
                        padding: const EdgeInsets.all(16),
                        decoration: _cardDecoration(),
                        child: Text(
                          _property.description!,
                          style: TextStyle(color: Colors.grey.shade700, height: 1.5),
                        ),
                      ),
                    ],

                    const SizedBox(height: 24),
                  ],
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  BoxDecoration _cardDecoration() => BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(color: Colors.black.withOpacity(0.04), blurRadius: 8, offset: const Offset(0, 2)),
        ],
      );

  Widget _sectionTitle(String title) => Padding(
        padding: const EdgeInsets.only(bottom: 8, left: 4),
        child: Text(title,
            style: TextStyle(fontSize: 13, fontWeight: FontWeight.w700, color: Colors.grey.shade600, letterSpacing: 0.5)),
      );

  Widget _featureItem(IconData icon, String label, String value) => SizedBox(
        width: 100,
        child: Column(
          children: [
            Icon(icon, color: const Color(0xFF1a3c5e), size: 22),
            const SizedBox(height: 4),
            Text(value, style: const TextStyle(fontWeight: FontWeight.w700, fontSize: 15)),
            Text(label, style: TextStyle(color: Colors.grey.shade500, fontSize: 11)),
          ],
        ),
      );

  Widget _amenityChip(IconData icon, String label, bool active) => Expanded(
        child: Container(
          padding: const EdgeInsets.symmetric(vertical: 12),
          decoration: BoxDecoration(
            color: active ? const Color(0xFF28a745).withOpacity(0.1) : Colors.grey.shade100,
            borderRadius: BorderRadius.circular(10),
          ),
          child: Column(
            children: [
              Icon(icon, color: active ? const Color(0xFF28a745) : Colors.grey.shade400, size: 20),
              const SizedBox(height: 4),
              Text(label,
                  style: TextStyle(
                      fontSize: 11,
                      color: active ? const Color(0xFF28a745) : Colors.grey.shade400,
                      fontWeight: FontWeight.w600)),
            ],
          ),
        ),
      );

  IconData _typeIcon(String type) {
    switch (type.toLowerCase()) {
      case 'appartement': return Icons.apartment;
      case 'maison': return Icons.house;
      case 'villa': return Icons.villa;
      case 'studio': return Icons.bed;
      case 'commerce': return Icons.store;
      case 'bureau': return Icons.business;
      case 'terrain': return Icons.landscape;
      default: return Icons.home;
    }
  }
}
