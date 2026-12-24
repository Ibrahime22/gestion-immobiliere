<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::with(['activeContract.tenant', 'owner']);

        // Filtres
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                  ->orWhere('reference', 'like', "%{$request->search}%")
                  ->orWhere('city', 'like', "%{$request->search}%")
                  ->orWhere('address', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        $properties = $query->latest()->paginate(12);

        $stats = [
            'total'       => Property::count(),
            'disponible'  => Property::where('status', 'disponible')->count(),
            'loué'        => Property::where('status', 'loué')->count(),
            'maintenance' => Property::where('status', 'maintenance')->count(),
        ];

        $cities = Property::distinct()->pluck('city')->sort();

        return view('properties.index', compact('properties', 'stats', 'cities'));
    }

    public function create()
    {
        return view('properties.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'type'         => 'required|in:appartement,maison,villa,studio,commerce,bureau,terrain',
            'description'  => 'nullable|string',
            'address'      => 'required|string|max:255',
            'city'         => 'required|string|max:100',
            'postal_code'  => 'required|string|max:10',
            'country'      => 'nullable|string|max:100',
            'surface'      => 'required|numeric|min:0',
            'rooms'        => 'nullable|integer|min:0',
            'bedrooms'     => 'nullable|integer|min:0',
            'bathrooms'    => 'nullable|integer|min:0',
            'floor'        => 'nullable|integer',
            'price'        => 'required|numeric|min:0',
            'rent_amount'  => 'required|numeric|min:0',
            'status'       => 'required|in:disponible,loué,maintenance,vendu',
            'has_parking'  => 'boolean',
            'has_elevator' => 'boolean',
            'is_furnished' => 'boolean',
            'image'        => 'nullable|image|max:2048',
        ]);
        $validated['country'] = $validated['country'] ?? 'Canada';

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('properties', 'public');
        }

        $validated['user_id'] = auth()->id();

        $property = Property::create($validated);

        return redirect()->route('properties.show', $property)
            ->with('success', "Propriété \"{$property->title}\" créée avec succès ! Référence: {$property->reference}");
    }

    public function show(Property $property)
    {
        $property->load(['activeContract.tenant', 'contracts.tenant', 'contracts.payments', 'owner']);
        return view('properties.show', compact('property'));
    }

    public function edit(Property $property)
    {
        return view('properties.edit', compact('property'));
    }

    public function update(Request $request, Property $property)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'type'         => 'required|in:appartement,maison,villa,studio,commerce,bureau,terrain',
            'description'  => 'nullable|string',
            'address'      => 'required|string|max:255',
            'city'         => 'required|string|max:100',
            'postal_code'  => 'required|string|max:10',
            'surface'      => 'required|numeric|min:0',
            'rooms'        => 'nullable|integer|min:0',
            'price'        => 'required|numeric|min:0',
            'rent_amount'  => 'required|numeric|min:0',
            'status'       => 'required|in:disponible,loué,maintenance,vendu',
            'has_parking'  => 'boolean',
            'has_elevator' => 'boolean',
            'is_furnished' => 'boolean',
            'image'        => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($property->image) {
                Storage::disk('public')->delete($property->image);
            }
            $validated['image'] = $request->file('image')->store('properties', 'public');
        }

        $property->update($validated);

        return redirect()->route('properties.show', $property)
            ->with('success', "Propriété \"{$property->title}\" mise à jour avec succès !");
    }

    public function destroy(Property $property)
    {
        if ($property->activeContract) {
            return redirect()->back()
                ->with('error', 'Impossible de supprimer une propriété avec un contrat actif.');
        }

        $title = $property->title;
        $property->delete();

        return redirect()->route('properties.index')
            ->with('success', "Propriété \"{$title}\" supprimée avec succès.");
    }

    public function contracts(Property $property)
    {
        $contracts = $property->contracts()->with('tenant', 'payments')->latest()->paginate(10);
        return view('properties.contracts', compact('property', 'contracts'));
    }
}
