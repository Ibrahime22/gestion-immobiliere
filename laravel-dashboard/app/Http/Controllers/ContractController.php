<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\Payment;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ContractController extends Controller
{
    public function index(Request $request)
    {
        $query = Contract::with(['property', 'tenant']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('contract_number', 'like', "%{$request->search}%")
                  ->orWhereHas('tenant', function ($q2) use ($request) {
                      $q2->where('first_name', 'like', "%{$request->search}%")
                         ->orWhere('last_name', 'like', "%{$request->search}%");
                  })
                  ->orWhereHas('property', function ($q2) use ($request) {
                      $q2->where('title', 'like', "%{$request->search}%");
                  });
            });
        }

        $contracts = $query->latest()->paginate(12);

        return view('contracts.index', compact('contracts'));
    }

    public function create()
{
    $properties = Property::where('status', 'disponible')->get();
    $tenants = Tenant::all();

    return view('contracts.create', compact('properties', 'tenants') + ['contract' => null]);
}
    public function store(Request $request)
    {
        $validated = $request->validate([
            'property_id'     => 'required|exists:properties,id',
            'tenant_id'       => 'required|exists:tenants,id',
            'start_date'      => 'required|date',
            'end_date'        => 'required|date|after:start_date',
            'rent_amount'     => 'required|numeric|min:0',
            'deposit_amount'  => 'required|numeric|min:0',
            'payment_day'     => 'required|integer|min:1|max:31',
            'status'          => 'required|in:actif,terminé,résilié,en_attente',
            'terms'           => 'nullable|string',
        ]);

        $contract = Contract::create($validated);

        // Générer automatiquement les paiements mensuels du contrat
        if ($contract->status === 'actif') {
            $this->generateMonthlyPayments($contract);
        }

        return redirect()->route('contracts.show', $contract)
            ->with('success', "Contrat \"{$contract->contract_number}\" créé avec succès !");
    }

    public function show(Contract $contract)
    {
        $contract->load(['property', 'tenant', 'payments']);
        return view('contracts.show', compact('contract'));
    }

    public function edit(Contract $contract)
    {
        $properties = Property::all();
        $tenants = Tenant::all();

        return view('contracts.edit', compact('contract', 'properties', 'tenants'));
    }

    public function update(Request $request, Contract $contract)
    {
        $validated = $request->validate([
            'property_id'     => 'required|exists:properties,id',
            'tenant_id'       => 'required|exists:tenants,id',
            'start_date'      => 'required|date',
            'end_date'        => 'required|date|after:start_date',
            'rent_amount'     => 'required|numeric|min:0',
            'deposit_amount'  => 'required|numeric|min:0',
            'payment_day'     => 'required|integer|min:1|max:31',
            'status'          => 'required|in:actif,terminé,résilié,en_attente',
            'terms'           => 'nullable|string',
        ]);

        $contract->update($validated);

        return redirect()->route('contracts.show', $contract)
            ->with('success', "Contrat \"{$contract->contract_number}\" mis à jour avec succès !");
    }

    public function terminate(Contract $contract)
    {
        $contract->update(['status' => 'résilié']);

        return redirect()->route('contracts.show', $contract)
            ->with('success', "Contrat \"{$contract->contract_number}\" résilié.");
    }

    public function destroy(Contract $contract)
    {
        $number = $contract->contract_number;
        $contract->delete();

        return redirect()->route('contracts.index')
            ->with('success', "Contrat \"{$number}\" supprimé.");
    }

    /**
     * Génère les paiements mensuels pour la durée du contrat
     */
    private function generateMonthlyPayments(Contract $contract): void
    {
        $start = Carbon::parse($contract->start_date);
        $end = Carbon::parse($contract->end_date);

        $current = $start->copy();

        while ($current->lte($end)) {
            Payment::create([
                'contract_id' => $contract->id,
                'amount'      => $contract->rent_amount,
                'due_date'    => $current->copy()->day((int) $contract->payment_day),
                'status'      => 'en_attente',
            ]);
            $current->addMonth();
        }
    }
}
