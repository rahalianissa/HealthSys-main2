<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index(Request $request)
    {
        if (auth()->user()->role === 'patient') return redirect()->route('patient.invoices');
        $invoices = Invoice::with('patient.user')->latest()->get();
        $patients = Patient::with('user')->get();
        if ($request->ajax()) return response()->json($invoices);
        return view('invoices.index', compact('invoices', 'patients'));
    }

    public function create()
    {
        return redirect()->route('invoices.index', array_merge(request()->query(), ['open' => 'new']));
    }

    public function edit(Invoice $invoice)
    {
        return redirect()->route('invoices.index', ['open' => $invoice->id]);
    }

    public function show(Invoice $invoice) { 
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json($invoice->load('patient.user', 'payments')); 
        }
        return redirect()->route('invoices.index', ['open' => $invoice->id]);
    }

    public function store(Request $request)
    {
        $request->validate(['patient_id' => 'required', 'amount' => 'required|numeric']);
        
        $invoiceNumber = 'INV-' . date('Ymd') . '-' . rand(1000, 9999);
        $invoice = Invoice::create([
            'invoice_number' => $invoiceNumber,
            'patient_id' => $request->patient_id,
            'amount' => $request->amount,
            'status' => 'pending',
            'issue_date' => now(),
            'due_date' => now()->addDays(7),
        ]);

        if ($request->ajax()) return response()->json(['success' => true, 'message' => 'Facture générée', 'invoice' => $invoice->load('patient.user')]);
        return back();
    }

    public function update(Request $request, Invoice $invoice)
    {
        $invoice->update($request->only(['amount', 'status', 'due_date', 'description']));
        if ($request->ajax()) return response()->json(['success' => true, 'message' => 'Facture mise à jour', 'invoice' => $invoice->load('patient.user')]);
        return back();
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        if (request()->ajax()) return response()->json(['success' => true, 'message' => 'Facture supprimée']);
        return back();
    }

    // ================= CLAIMS =================

    public function cnamClaims()
    {
        $claims = Invoice::where('cnam_amount', '>', 0)->where('cnam_paid', false)->with('patient.user')->latest()->get();
        return view('invoices.cnam-claims', compact('claims'));
    }

    public function mutuelleClaims()
    {
        $claims = Invoice::where('mutuelle_amount', '>', 0)->where('mutuelle_paid', false)->with('patient.user')->latest()->get();
        return view('invoices.mutuelle-claims', compact('claims'));
    }

    // ================= PAYMENTS =================

    public function paymentPage(Invoice $invoice, Request $request)
    {
        $type = $request->get('type', 'patient');
        $maxAmount = $invoice->amount - $invoice->paid_amount; // Simplified for now
        return view('invoices.pay', compact('invoice', 'type', 'maxAmount'));
    }

    public function processPayment(Request $request, Invoice $invoice)
    {
        Payment::create([
            'invoice_id' => $invoice->id,
            'amount' => $request->amount,
            'payment_type' => $request->payment_type ?? 'patient',
            'payment_method' => $request->payment_method ?? 'cash',
            'payment_date' => now(),
            'status' => 'completed',
        ]);

        $invoice->paid_amount += $request->amount;
        if($invoice->paid_amount >= $invoice->amount) $invoice->status = 'paid';
        $invoice->save();

        return redirect()->route('invoices.index')->with('success', 'Paiement enregistré');
    }
}
