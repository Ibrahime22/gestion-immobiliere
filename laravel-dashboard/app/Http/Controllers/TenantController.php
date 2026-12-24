<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    public function index(Request $request)
    {
        $query = Tenant::with('activeContract.property');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('first_name', 'like', "%{$request->search}%")
                  ->orWhere('last_name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%")
                  ->orWhere('phone', 'like', "%{$request->search}%");
            });
        }

        $tenants = $query->latest()->paginate(12);

        return view('tenants.index', compact('tenants'));
    }

    public function create()
{
    return view('tenants.create', ['tenant' => null]);
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name'     => 'required|string|max:100',
            'last_name'      => 'required|string|max:100',
            'email'          => 'required|email|unique:tenants,email',
            'phone'          => 'required|string|max:20',
            'cin'            => 'nullable|string|unique:tenants,cin',
            'birth_date'     => 'nullable|date',
            'address'        => 'nullable|string',
            'profession'     => 'nullable|string|max:150',
            'monthly_income' => 'nullable|numeric|min:0',
            'notes'          => 'nullable|string',
        ]);

        $tenant = Tenant::create($validated);

        return redirect()->route('tenants.show', $tenant)
            ->with('success', "Locataire \"{$tenant->full_name}\" ajouté avec succès !");
    }

    public function show(Tenant $tenant)
    {
        $tenant->load(['contracts.property', 'contracts.payments']);
        return view('tenants.show', compact('tenant'));
    }

    public function edit(Tenant $tenant)
    {
        return view('tenants.edit', compact('tenant'));
    }

    public function update(Request $request, Tenant $tenant)
    {
        $validated = $request->validate([
            'first_name'     => 'required|string|max:100',
            'last_name'      => 'required|string|max:100',
            'email'          => 'required|email|unique:tenants,email,' . $tenant->id,
            'phone'          => 'required|string|max:20',
            'cin'            => 'nullable|string|unique:tenants,cin,' . $tenant->id,
            'birth_date'     => 'nullable|date',
            'address'        => 'nullable|string',
            'profession'     => 'nullable|string|max:150',
            'monthly_income' => 'nullable|numeric|min:0',
            'notes'          => 'nullable|string',
        ]);

        $tenant->update($validated);

        return redirect()->route('tenants.show', $tenant)
            ->with('success', "Locataire \"{$tenant->full_name}\" mis à jour avec succès !");
    }

    public function destroy(Tenant $tenant)
    {
        if ($tenant->activeContract) {
            return redirect()->back()
                ->with('error', 'Impossible de supprimer un locataire ayant un contrat actif.');
        }

        $name = $tenant->full_name;
        $tenant->delete();

        return redirect()->route('tenants.index')
            ->with('success', "Locataire \"{$name}\" supprimé avec succès.");
    }
}
