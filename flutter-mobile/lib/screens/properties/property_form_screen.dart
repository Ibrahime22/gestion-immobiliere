// lib/screens/properties/property_form_screen.dart

import 'package:flutter/material.dart';
import '../../models/property.dart';
import '../../services/api_service.dart';

class PropertyFormScreen extends StatefulWidget {
  final Property? property; // null = création, sinon = édition

  const PropertyFormScreen({super.key, this.property});

  @override
  State<PropertyFormScreen> createState() => _PropertyFormScreenState();
}

class _PropertyFormScreenState extends State<PropertyFormScreen> {
  final _formKey = GlobalKey<FormState>();

  late TextEditingController _titleController;
  late TextEditingController _descriptionController;
  late TextEditingController _addressController;
  late TextEditingController _cityController;
  late TextEditingController _postalCodeController;
  late TextEditingController _surfaceController;
  late TextEditingController _roomsController;
  late TextEditingController _bedroomsController;
  late TextEditingController _bathroomsController;
  late TextEditingController _priceController;
  late TextEditingController _rentController;

  String _type = 'appartement';
  String _status = 'disponible';
  bool _hasParking = false;
  bool _hasElevator = false;
  bool _isFurnished = false;

  bool _isSaving = false;
  String? _error;

  bool get _isEditing => widget.property != null;

  @override
  void initState() {
    super.initState();
    final p = widget.property;
    _titleController = TextEditingController(text: p?.title ?? '');
    _descriptionController = TextEditingController(text: p?.description ?? '');
    _addressController = TextEditingController(text: p?.address ?? '');
    _cityController = TextEditingController(text: p?.city ?? '');
    _postalCodeController = TextEditingController(text: p?.postalCode ?? '');
    _surfaceController = TextEditingController(text: p?.surface.toString() ?? '');
    _roomsController = TextEditingController(text: p?.rooms?.toString() ?? '');
    _bedroomsController = TextEditingController(text: p?.bedrooms?.toString() ?? '');
    _bathroomsController = TextEditingController(text: p?.bathrooms?.toString() ?? '');
    _priceController = TextEditingController(text: p?.price.toString() ?? '');
    _rentController = TextEditingController(text: p?.rentAmount.toString() ?? '');

    if (p != null) {
      _type = p.type;
      _status = p.status;
      _hasParking = p.hasParking;
      _hasElevator = p.hasElevator;
      _isFurnished = p.isFurnished;
    }
  }

  @override
  void dispose() {
    _titleController.dispose();
    _descriptionController.dispose();
    _addressController.dispose();
    _cityController.dispose();
    _postalCodeController.dispose();
    _surfaceController.dispose();
    _roomsController.dispose();
    _bedroomsController.dispose();
    _bathroomsController.dispose();
    _priceController.dispose();
    _rentController.dispose();
    super.dispose();
  }

  Future<void> _save() async {
    if (!_formKey.currentState!.validate()) return;

    setState(() { _isSaving = true; _error = null; });

    final property = Property(
      id: widget.property?.id,
      title: _titleController.text.trim(),
      type: _type,
      description: _descriptionController.text.trim(),
      address: _addressController.text.trim(),
      city: _cityController.text.trim(),
      postalCode: _postalCodeController.text.trim(),
      surface: double.tryParse(_surfaceController.text) ?? 0,
      rooms: int.tryParse(_roomsController.text),
      bedrooms: int.tryParse(_bedroomsController.text),
      bathrooms: int.tryParse(_bathroomsController.text),
      price: double.tryParse(_priceController.text) ?? 0,
      rentAmount: double.tryParse(_rentController.text) ?? 0,
      status: _status,
      hasParking: _hasParking,
      hasElevator: _hasElevator,
      isFurnished: _isFurnished,
    );

    try {
      if (_isEditing) {
        await ApiService.updateProperty(widget.property!.id!, property);
      } else {
        await ApiService.createProperty(property);
      }

      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(_isEditing
                ? 'Propriété mise à jour avec succès'
                : 'Propriété créée avec succès'),
            backgroundColor: Colors.green,
          ),
        );
        Navigator.pop(context, true);
      }
    } on ApiException catch (e) {
      setState(() { _error = e.message; });
    } catch (e) {
      setState(() { _error = 'Erreur de connexion au serveur'; });
    } finally {
      if (mounted) setState(() { _isSaving = false; });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFFf5f7fb),
      appBar: AppBar(
        title: Text(_isEditing ? 'Modifier la propriété' : 'Nouvelle propriété'),
      ),
      body: Form(
        key: _formKey,
        child: ListView(
          padding: const EdgeInsets.all(16),
          children: [
            if (_error != null)
              Container(
                margin: const EdgeInsets.only(bottom: 16),
                padding: const EdgeInsets.all(12),
                decoration: BoxDecoration(
                  color: Colors.red.shade50,
                  borderRadius: BorderRadius.circular(10),
                  border: Border.all(color: Colors.red.shade200),
                ),
                child: Row(
                  children: [
                    Icon(Icons.error_outline, color: Colors.red.shade700),
                    const SizedBox(width: 8),
                    Expanded(
                      child: Text(_error!,
                          style: TextStyle(color: Colors.red.shade700)),
                    ),
                  ],
                ),
              ),

            _section('Informations générales'),
            _card([
              TextFormField(
                controller: _titleController,
                decoration: const InputDecoration(
                  labelText: 'Titre *',
                  prefixIcon: Icon(Icons.title),
                ),
                validator: (v) => v!.isEmpty ? 'Le titre est requis' : null,
              ),
              const SizedBox(height: 16),
              DropdownButtonFormField<String>(
                value: _type,
                decoration: const InputDecoration(
                  labelText: 'Type *',
                  prefixIcon: Icon(Icons.category),
                ),
                items: propertyTypes
                    .map((t) => DropdownMenuItem(
                          value: t['value'],
                          child: Text(t['label']!),
                        ))
                    .toList(),
                onChanged: (v) => setState(() => _type = v!),
              ),
              const SizedBox(height: 16),
              TextFormField(
                controller: _descriptionController,
                maxLines: 3,
                decoration: const InputDecoration(
                  labelText: 'Description',
                  prefixIcon: Icon(Icons.description),
                  alignLabelWithHint: true,
                ),
              ),
            ]),

            _section('Localisation'),
            _card([
              TextFormField(
                controller: _addressController,
                decoration: const InputDecoration(
                  labelText: 'Adresse *',
                  prefixIcon: Icon(Icons.location_on),
                ),
                validator: (v) => v!.isEmpty ? 'L\'adresse est requise' : null,
              ),
              const SizedBox(height: 16),
              Row(
                children: [
                  Expanded(
                    child: TextFormField(
                      controller: _cityController,
                      decoration: const InputDecoration(
                        labelText: 'Ville *',
                        prefixIcon: Icon(Icons.location_city),
                      ),
                      validator: (v) => v!.isEmpty ? 'Requis' : null,
                    ),
                  ),
                  const SizedBox(width: 12),
                  Expanded(
                    child: TextFormField(
                      controller: _postalCodeController,
                      decoration: const InputDecoration(
                        labelText: 'Code postal',
                        prefixIcon: Icon(Icons.markunread_mailbox),
                      ),
                    ),
                  ),
                ],
              ),
            ]),

            _section('Caractéristiques'),
            _card([
              TextFormField(
                controller: _surfaceController,
                keyboardType: const TextInputType.numberWithOptions(decimal: true),
                decoration: const InputDecoration(
                  labelText: 'Surface (m²) *',
                  prefixIcon: Icon(Icons.square_foot),
                  suffixText: 'm²',
                ),
                validator: (v) {
                  if (v!.isEmpty) return 'Requis';
                  if (double.tryParse(v) == null) return 'Nombre invalide';
                  if (double.parse(v) <= 0) return 'Doit être positif';
                  return null;
                },
              ),
              const SizedBox(height: 16),
              Row(
                children: [
                  Expanded(
                    child: TextFormField(
                      controller: _roomsController,
                      keyboardType: TextInputType.number,
                      decoration: const InputDecoration(
                        labelText: 'Pièces',
                        prefixIcon: Icon(Icons.door_front_door),
                      ),
                    ),
                  ),
                  const SizedBox(width: 8),
                  Expanded(
                    child: TextFormField(
                      controller: _bedroomsController,
                      keyboardType: TextInputType.number,
                      decoration: const InputDecoration(
                        labelText: 'Chambres',
                        prefixIcon: Icon(Icons.bed),
                      ),
                    ),
                  ),
                  const SizedBox(width: 8),
                  Expanded(
                    child: TextFormField(
                      controller: _bathroomsController,
                      keyboardType: TextInputType.number,
                      decoration: const InputDecoration(
                        labelText: 'SDB',
                        prefixIcon: Icon(Icons.bathtub),
                      ),
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 8),
              SwitchListTile(
                title: const Text('Parking'),
                secondary: const Icon(Icons.local_parking),
                value: _hasParking,
                onChanged: (v) => setState(() => _hasParking = v),
                contentPadding: EdgeInsets.zero,
              ),
              SwitchListTile(
                title: const Text('Ascenseur'),
                secondary: const Icon(Icons.elevator),
                value: _hasElevator,
                onChanged: (v) => setState(() => _hasElevator = v),
                contentPadding: EdgeInsets.zero,
              ),
              SwitchListTile(
                title: const Text('Meublé'),
                secondary: const Icon(Icons.chair),
                value: _isFurnished,
                onChanged: (v) => setState(() => _isFurnished = v),
                contentPadding: EdgeInsets.zero,
              ),
            ]),

            _section('Prix et statut'),
            _card([
              TextFormField(
                controller: _priceController,
                keyboardType: const TextInputType.numberWithOptions(decimal: true),
                decoration: const InputDecoration(
                  labelText: 'Prix / Valeur (\$) *',
                  prefixIcon: Icon(Icons.attach_money),
                ),
                validator: (v) {
                  if (v!.isEmpty) return 'Requis';
                  if (double.tryParse(v) == null) return 'Nombre invalide';
                  return null;
                },
              ),
              const SizedBox(height: 16),
              TextFormField(
                controller: _rentController,
                keyboardType: const TextInputType.numberWithOptions(decimal: true),
                decoration: const InputDecoration(
                  labelText: 'Loyer mensuel (\$) *',
                  prefixIcon: Icon(Icons.payments),
                  suffixText: '\$/mois',
                ),
                validator: (v) {
                  if (v!.isEmpty) return 'Requis';
                  if (double.tryParse(v) == null) return 'Nombre invalide';
                  return null;
                },
              ),
              const SizedBox(height: 16),
              DropdownButtonFormField<String>(
                value: _status,
                decoration: const InputDecoration(
                  labelText: 'Statut *',
                  prefixIcon: Icon(Icons.flag),
                ),
                items: propertyStatuses
                    .map((s) => DropdownMenuItem(
                          value: s['value'],
                          child: Text(s['label']!),
                        ))
                    .toList(),
                onChanged: (v) => setState(() => _status = v!),
              ),
            ]),

            const SizedBox(height: 24),

            SizedBox(
              height: 52,
              child: ElevatedButton.icon(
                onPressed: _isSaving ? null : _save,
                icon: _isSaving
                    ? const SizedBox(
                        width: 18, height: 18,
                        child: CircularProgressIndicator(
                            color: Colors.white, strokeWidth: 2),
                      )
                    : Icon(_isEditing ? Icons.save : Icons.add),
                label: Text(
                  _isSaving
                      ? 'Enregistrement...'
                      : _isEditing
                          ? 'Enregistrer les modifications'
                          : 'Créer la propriété',
                  style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w600),
                ),
              ),
            ),
            const SizedBox(height: 24),
          ],
        ),
      ),
    );
  }

  Widget _section(String title) => Padding(
        padding: const EdgeInsets.only(bottom: 8, top: 8, left: 4),
        child: Text(
          title,
          style: TextStyle(
            fontSize: 13,
            fontWeight: FontWeight.w700,
            color: Colors.grey.shade600,
            letterSpacing: 0.5,
          ),
        ),
      );

  Widget _card(List<Widget> children) => Container(
        margin: const EdgeInsets.only(bottom: 16),
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(12),
          boxShadow: [
            BoxShadow(
              color: Colors.black.withOpacity(0.04),
              blurRadius: 8,
              offset: const Offset(0, 2),
            ),
          ],
        ),
        child: Column(crossAxisAlignment: CrossAxisAlignment.stretch, children: children),
      );
}
