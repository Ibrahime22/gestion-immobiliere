// lib/screens/properties/property_list_screen.dart

import 'package:flutter/material.dart';
import '../../models/property.dart';
import '../../services/api_service.dart';
import 'property_detail_screen.dart';
import 'property_form_screen.dart';
import 'laravel_properties_screen.dart';
class PropertyListScreen extends StatefulWidget {
  const PropertyListScreen({super.key});

  @override
  State<PropertyListScreen> createState() => _PropertyListScreenState();
}

class _PropertyListScreenState extends State<PropertyListScreen> {
  List<Property> _properties = [];
  bool _isLoading = true;
  bool _isLoadingMore = false;
  String? _error;

  int _currentPage = 0;
  int _totalPages = 0;
  int _totalItems = 0;

  final _searchController = TextEditingController();
  String? _selectedType;
  String? _selectedStatus;

  final _scrollController = ScrollController();

  @override
  void initState() {
    super.initState();
    _loadProperties();
    _scrollController.addListener(_onScroll);
  }

  @override
  void dispose() {
    _searchController.dispose();
    _scrollController.dispose();
    super.dispose();
  }

  void _onScroll() {
    if (_scrollController.position.pixels >=
        _scrollController.position.maxScrollExtent - 200) {
      if (!_isLoadingMore && _currentPage < _totalPages - 1) {
        _loadMore();
      }
    }
  }

  Future<void> _loadProperties({bool reset = true}) async {
    if (reset) {
      setState(() { _isLoading = true; _error = null; _currentPage = 0; });
    }

    try {
      final result = await ApiService.getProperties(
        page: 0,
        size: 12,
        search: _searchController.text,
        type: _selectedType,
        status: _selectedStatus,
      );

      if (mounted) {
        setState(() {
          _properties = result['properties'];
          _totalPages = result['totalPages'];
          _totalItems = result['totalItems'];
          _currentPage = 0;
          _isLoading = false;
        });
      }
    } on ApiException catch (e) {
      if (mounted) setState(() { _error = e.message; _isLoading = false; });
    } catch (e) {
      if (mounted) setState(() { _error = 'Erreur de connexion'; _isLoading = false; });
    }
  }

  Future<void> _loadMore() async {
    setState(() { _isLoadingMore = true; });
    try {
      final result = await ApiService.getProperties(
        page: _currentPage + 1,
        size: 12,
        search: _searchController.text,
        type: _selectedType,
        status: _selectedStatus,
      );
      if (mounted) {
        setState(() {
          _properties.addAll(result['properties']);
          _currentPage++;
          _isLoadingMore = false;
        });
      }
    } catch (_) {
      if (mounted) setState(() { _isLoadingMore = false; });
    }
  }

  Future<void> _deleteProperty(Property property) async {
    final confirmed = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Confirmer la suppression'),
        content: Text('Supprimer "${property.title}" ?'),
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        actions: [
          IconButton(
            icon: const Icon(Icons.cloud_sync),
            tooltip: 'Voir via Laravel API',
            onPressed: () {
              Navigator.push(
                context,
                MaterialPageRoute(builder: (_) => const LaravelPropertiesScreen()),
              );
            },
          ),          TextButton(
            onPressed: () => Navigator.pop(ctx, false),
            child: const Text('Annuler'),
          ),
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
        await ApiService.deleteProperty(property.id!);
        _loadProperties();
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text('${property.title} supprimé'),
              backgroundColor: Colors.green,
            ),
          );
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

  Color _statusColor(String status) {
    switch (status.toLowerCase()) {
      case 'disponible': return const Color(0xFF28a745);
      case 'loue':
      case 'loué': return const Color(0xFF007bff);
      case 'maintenance': return const Color(0xFFffc107);
      case 'vendu': return const Color(0xFF6c757d);
      default: return Colors.grey;
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFFf5f7fb),
      appBar: AppBar(
        title: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Propriétés',
                style: TextStyle(fontWeight: FontWeight.w700)),
            Text('$_totalItems bien(s) immobilier(s)',
                style: const TextStyle(fontSize: 12, color: Colors.white70)),
          ],
        ),
        actions: [
          IconButton(
            icon: const Icon(Icons.cloud_sync),
            tooltip: 'Voir via Laravel API',
            onPressed: () {
              Navigator.push(
                context,
                MaterialPageRoute(builder: (_) => const LaravelPropertiesScreen()),
              );
            },
          ),          IconButton(
            icon: const Icon(Icons.logout),
            onPressed: () async {
              await ApiService.logout();
              if (mounted) Navigator.pushReplacementNamed(context, '/login');
            },
          ),
        ],
      ),
      floatingActionButton: FloatingActionButton.extended(
        onPressed: () async {
          final created = await Navigator.push<bool>(
            context,
            MaterialPageRoute(builder: (_) => const PropertyFormScreen()),
          );
          if (created == true) _loadProperties();
        },
        icon: const Icon(Icons.add),
        label: const Text('Ajouter'),
        backgroundColor: const Color(0xFFf0a500),
        foregroundColor: Colors.white,
      ),
      body: Column(
        children: [
          // Barre de recherche et filtres
          Container(
            color: const Color(0xFF1a3c5e),
            padding: const EdgeInsets.fromLTRB(16, 0, 16, 16),
            child: Column(
              children: [
                // Recherche
                TextField(
                  controller: _searchController,
                  style: const TextStyle(color: Colors.white),
                  decoration: InputDecoration(
                    hintText: 'Rechercher propriété, ville...',
                    hintStyle: const TextStyle(color: Colors.white54),
                    prefixIcon: const Icon(Icons.search, color: Colors.white54),
                    suffixIcon: _searchController.text.isNotEmpty
                        ? IconButton(
                            icon: const Icon(Icons.clear, color: Colors.white54),
                            onPressed: () {
                              _searchController.clear();
                              _loadProperties();
                            },
                          )
                        : null,
                    filled: true,
                    fillColor: Colors.white.withOpacity(0.1),
                    border: OutlineInputBorder(
                      borderRadius: BorderRadius.circular(10),
                      borderSide: BorderSide.none,
                    ),
                    contentPadding: const EdgeInsets.symmetric(vertical: 12),
                  ),
                  onSubmitted: (_) => _loadProperties(),
                ),
                const SizedBox(height: 10),
                // Filtres
                Row(
                  children: [
                    Expanded(child: _buildFilterChip('Type', _selectedType, [
                      'appartement', 'maison', 'villa', 'studio', 'commerce', 'bureau'
                    ], (v) => setState(() { _selectedType = v; _loadProperties(); }))),
                    const SizedBox(width: 8),
                    Expanded(child: _buildFilterChip('Statut', _selectedStatus, [
                      'disponible', 'loue', 'maintenance', 'vendu'
                    ], (v) => setState(() { _selectedStatus = v; _loadProperties(); }))),
                  ],
                ),
              ],
            ),
          ),

          // Liste
          Expanded(
            child: _isLoading
                ? const Center(child: CircularProgressIndicator())
                : _error != null
                    ? _buildError()
                    : _properties.isEmpty
                        ? _buildEmpty()
                        : RefreshIndicator(
                            onRefresh: () => _loadProperties(),
                            child: _buildPropertyList(),
                          ),
          ),
        ],
      ),
    );
  }

  Widget _buildPropertyList() {
    return ListView.builder(
      controller: _scrollController,
      padding: const EdgeInsets.all(16),
      itemCount: _properties.length + (_isLoadingMore ? 1 : 0),
      itemBuilder: (context, index) {
        if (index == _properties.length) {
          return const Center(
              child: Padding(
            padding: EdgeInsets.all(16),
            child: CircularProgressIndicator(),
          ));
        }
        return _PropertyCard(
          property: _properties[index],
          statusColor: _statusColor(_properties[index].status),
          onTap: () async {
            await Navigator.push(
              context,
              MaterialPageRoute(
                builder: (_) =>
                    PropertyDetailScreen(property: _properties[index]),
              ),
            );
            _loadProperties();
          },
          onDelete: () => _deleteProperty(_properties[index]),
        );
      },
    );
  }

  Widget _buildFilterChip(String label, String? current, List<String> options,
      Function(String?) onSelected) {
    return GestureDetector(
      onTap: () async {
        final selected = await showModalBottomSheet<String>(
          context: context,
          shape: const RoundedRectangleBorder(
            borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
          ),
          builder: (ctx) => _FilterSheet(
              label: label, current: current, options: options),
        );
        if (selected != null) onSelected(selected == '' ? null : selected);
      },
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
        decoration: BoxDecoration(
          color: current != null
              ? const Color(0xFFf0a500)
              : Colors.white.withOpacity(0.1),
          borderRadius: BorderRadius.circular(8),
        ),
        child: Row(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            Text(
              current != null ? current.capitalize() : label,
              style: const TextStyle(color: Colors.white, fontSize: 13),
            ),
            const Icon(Icons.arrow_drop_down, color: Colors.white, size: 20),
          ],
        ),
      ),
    );
  }

  Widget _buildError() => Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Icon(Icons.error_outline, size: 64, color: Colors.red),
            const SizedBox(height: 16),
            Text(_error!, textAlign: TextAlign.center),
            const SizedBox(height: 16),
            ElevatedButton(
              onPressed: _loadProperties,
              child: const Text('Réessayer'),
            ),
          ],
        ),
      );

  Widget _buildEmpty() => Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Icon(Icons.apartment, size: 80, color: Colors.grey.shade300),
            const SizedBox(height: 16),
            Text(
              'Aucune propriété trouvée',
              style: TextStyle(color: Colors.grey.shade600, fontSize: 16),
            ),
            const SizedBox(height: 8),
            Text(
              'Appuyez sur + pour en ajouter une',
              style: TextStyle(color: Colors.grey.shade400, fontSize: 13),
            ),
          ],
        ),
      );
}

// =========== PROPERTY CARD ===========
class _PropertyCard extends StatelessWidget {
  final Property property;
  final Color statusColor;
  final VoidCallback onTap;
  final VoidCallback onDelete;

  const _PropertyCard({
    required this.property,
    required this.statusColor,
    required this.onTap,
    required this.onDelete,
  });

  @override
  Widget build(BuildContext context) {
    return Card(
      margin: const EdgeInsets.only(bottom: 12),
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(12),
        child: Padding(
          padding: const EdgeInsets.all(16),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                children: [
                  // Icon type
                  Container(
                    width: 48, height: 48,
                    decoration: BoxDecoration(
                      color: const Color(0xFF1a3c5e).withOpacity(0.1),
                      borderRadius: BorderRadius.circular(12),
                    ),
                    child: Icon(
                      _typeIcon(property.type),
                      color: const Color(0xFF1a3c5e),
                    ),
                  ),
                  const SizedBox(width: 12),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        if (property.reference != null)
                          Text(
                            property.reference!,
                            style: TextStyle(
                              color: Colors.grey.shade500,
                              fontSize: 11,
                              fontFamily: 'monospace',
                            ),
                          ),
                        Text(
                          property.title,
                          style: const TextStyle(
                            fontWeight: FontWeight.w600,
                            fontSize: 15,
                          ),
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                        ),
                        Row(
                          children: [
                            Icon(Icons.location_on,
                                size: 13, color: Colors.grey.shade400),
                            Text(
                              ' ${property.city}',
                              style: TextStyle(
                                color: Colors.grey.shade500,
                                fontSize: 12,
                              ),
                            ),
                          ],
                        ),
                      ],
                    ),
                  ),
                  // Status badge
                  Container(
                    padding: const EdgeInsets.symmetric(
                        horizontal: 10, vertical: 4),
                    decoration: BoxDecoration(
                      color: statusColor.withOpacity(0.1),
                      borderRadius: BorderRadius.circular(20),
                    ),
                    child: Text(
                      property.statusLabel,
                      style: TextStyle(
                          color: statusColor,
                          fontSize: 12,
                          fontWeight: FontWeight.w600),
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 12),
              const Divider(height: 1),
              const SizedBox(height: 12),
              Row(
                children: [
                  _InfoChip(
                      icon: Icons.square_foot,
                      label: '${property.surface} m²'),
                  if (property.rooms != null)
                    _InfoChip(
                        icon: Icons.door_front_door,
                        label: '${property.rooms} pièces'),
                  const Spacer(),
                  Text(
                    '${property.rentAmount.toStringAsFixed(0)} \$/mois',
                    style: const TextStyle(
                      color: Color(0xFF1a3c5e),
                      fontWeight: FontWeight.w700,
                      fontSize: 15,
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 12),
              Row(
                mainAxisAlignment: MainAxisAlignment.end,
                children: [
                  OutlinedButton.icon(
                    onPressed: () async {
                      final edited = await Navigator.push<bool>(
                        context,
                        MaterialPageRoute(
                          builder: (_) =>
                              PropertyFormScreen(property: property),
                        ),
                      );
                    },
                    icon: const Icon(Icons.edit, size: 16),
                    label: const Text('Modifier'),
                    style: OutlinedButton.styleFrom(
                      foregroundColor: const Color(0xFF1a3c5e),
                      padding: const EdgeInsets.symmetric(
                          horizontal: 16, vertical: 8),
                    ),
                  ),
                  const SizedBox(width: 8),
                  OutlinedButton.icon(
                    onPressed: onDelete,
                    icon: const Icon(Icons.delete, size: 16),
                    label: const Text('Supprimer'),
                    style: OutlinedButton.styleFrom(
                      foregroundColor: Colors.red,
                      side: const BorderSide(color: Colors.red),
                      padding: const EdgeInsets.symmetric(
                          horizontal: 16, vertical: 8),
                    ),
                  ),
                ],
              ),
            ],
          ),
        ),
      ),
    );
  }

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

class _InfoChip extends StatelessWidget {
  final IconData icon;
  final String label;

  const _InfoChip({required this.icon, required this.label});

  @override
  Widget build(BuildContext context) {
    return Container(
      margin: const EdgeInsets.only(right: 8),
      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
      decoration: BoxDecoration(
        color: Colors.grey.shade100,
        borderRadius: BorderRadius.circular(6),
      ),
      child: Row(
        children: [
          Icon(icon, size: 12, color: Colors.grey.shade600),
          const SizedBox(width: 4),
          Text(label,
              style: TextStyle(fontSize: 12, color: Colors.grey.shade700)),
        ],
      ),
    );
  }
}

class _FilterSheet extends StatelessWidget {
  final String label;
  final String? current;
  final List<String> options;

  const _FilterSheet({
    required this.label,
    required this.current,
    required this.options,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(20),
      child: Column(
        mainAxisSize: MainAxisSize.min,
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text('Filtrer par $label',
              style: const TextStyle(fontSize: 18, fontWeight: FontWeight.w700)),
          const SizedBox(height: 16),
          ListTile(
            title: const Text('Tous'),
            leading: current == null
                ? const Icon(Icons.check_circle, color: Color(0xFF1a3c5e))
                : const Icon(Icons.circle_outlined),
            onTap: () => Navigator.pop(context, ''),
          ),
          const Divider(),
          ...options.map((opt) => ListTile(
                title: Text(opt.capitalize()),
                leading: current == opt
                    ? const Icon(Icons.check_circle, color: Color(0xFF1a3c5e))
                    : const Icon(Icons.circle_outlined),
                onTap: () => Navigator.pop(context, opt),
              )),
        ],
      ),
    );
  }
}

// Extension capitalize
extension StringExtension on String {
  String capitalize() =>
      isNotEmpty ? '${this[0].toUpperCase()}${substring(1)}' : this;
}
