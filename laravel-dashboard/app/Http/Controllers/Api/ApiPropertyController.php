<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;

class ApiPropertyController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::with('owner')->whereNull('deleted_at');

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%'.$request->search.'%')
                  ->orWhere('city', 'like', '%'.$request->search.'%')
                  ->orWhere('address', 'like', '%'.$request->search.'%');
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->type) {
            $query->where('type', $request->type);
        }

        $properties = $query->orderBy('created_at', 'desc')->paginate(10);

        return response()->json($properties);
    }

    public function show($id)
    {
        $property = Property::with('owner')->whereNull('deleted_at')->findOrFail($id);
        return response()->json($property);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'type'        => 'required|string',
            'address'     => 'required|string',
            'city'        => 'required|string',
            'postal_code' => 'required|string',
            'surface'     => 'required|numeric',
            'price'       => 'required|numeric',
            'rent_amount' => 'required|numeric',
            'status'      => 'required|string',
        ]);

        $validated['country']  = $validated['country'] ?? 'Canada';
        $validated['user_id']  = $request->user()->id;
        $validated['reference'] = 'REF-'.date('Y').'-'.str_pad(Property::count() + 1, 4, '0', STR_PAD_LEFT);

        $property = Property::create($validated);

        return response()->json($property, 201);
    }

    public function update(Request $request, $id)
    {
        $property = Property::whereNull('deleted_at')->findOrFail($id);

        $validated = $request->validate([
            'title'       => 'sometimes|string|max:255',
            'type'        => 'sometimes|string',
            'address'     => 'sometimes|string',
            'city'        => 'sometimes|string',
            'postal_code' => 'sometimes|string',
            'surface'     => 'sometimes|numeric',
            'price'       => 'sometimes|numeric',
            'rent_amount' => 'sometimes|numeric',
            'status'      => 'sometimes|string',
        ]);

        $property->update($validated);

        return response()->json($property);
    }

    public function destroy($id)
    {
        $property = Property::whereNull('deleted_at')->findOrFail($id);
        $property->update(['deleted_at' => now()]);
        return response()->json(['message' => 'Propriété supprimée']);
    }
}
