<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Contract;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['contract.tenant', 'contract.property']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('month')) {
            [$year, $month] = explode('-', $request->month);
            $query->whereYear('due_date', $year)->whereMonth('due_date', $month);
        }

        $payments = $query->latest('due_date')->paginate(15);

        $stats = [
            'total_payé'     => Payment::where('status', 'payé')->sum('amount'),
            'total_attente'  => Payment::where('status', 'en_attente')->sum('amount'),
            'total_retard'   => Payment::where('status', 'retard')->sum('amount'),
        ];

        return view('payments.index', compact('payments', 'stats'));
    }

    public function pending()
    {
        $payments = Payment::with(['contract.tenant', 'contract.property'])
            ->whereIn('status', ['en_attente', 'retard'])
            ->orderBy('due_date')
            ->paginate(15);

        return view('payments.pending', compact('payments'));
    }

    public function create()
    {
        $contracts = Contract::where('status', 'actif')->with('tenant', 'property')->get();
        return view('payments.create', compact('contracts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'contract_id'    => 'required|exists:contracts,id',
            'amount'         => 'required|numeric|min:0',
            'due_date'       => 'required|date',
            'paid_date'      => 'nullable|date',
            'status'         => 'required|in:payé,en_attente,retard,partiel',
            'payment_method' => 'nullable|in:virement,chèque,espèces,carte',
            'notes'          => 'nullable|string',
        ]);

        $payment = Payment::create($validated);

        return redirect()->route('payments.index')
            ->with('success', 'Paiement enregistré avec succès !');
    }

    public function edit(Payment $payment)
    {
        $payment->load('contract.tenant', 'contract.property');
        return view('payments.edit', compact('payment'));
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'amount'         => 'required|numeric|min:0',
            'due_date'       => 'required|date',
            'paid_date'      => 'nullable|date',
            'status'         => 'required|in:payé,en_attente,retard,partiel',
            'payment_method' => 'nullable|in:virement,chèque,espèces,carte',
            'notes'          => 'nullable|string',
        ]);

        // Si le statut passe à "payé" et qu'aucune date de paiement n'est définie
        if ($validated['status'] === 'payé' && empty($validated['paid_date'])) {
            $validated['paid_date'] = Carbon::now()->toDateString();
        }

        $payment->update($validated);

        return redirect()->route('payments.index')
            ->with('success', 'Paiement mis à jour avec succès !');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()->route('payments.index')
            ->with('success', 'Paiement supprimé avec succès.');
    }
}
