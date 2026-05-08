@extends('layouts.app')

@section('page_title', 'Facturation')
@section('page_subtitle', 'Gestion des honoraires et paiements')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
    body { font-family: 'Plus Jakarta Sans', sans-serif; }

    .premium-header {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 2.5rem;
        padding: 3rem;
        margin-bottom: 3rem;
    }

    .invoice-card {
        background: white;
        border-radius: 2rem;
        border: 1px solid rgba(0,0,0,0.03);
        transition: all 0.3s ease;
    }

    .invoice-card:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0,0,0,0.05); }

    .premium-input {
        background: rgba(241, 245, 249, 0.5);
        border: 1px solid #E2E8F0;
        border-radius: 1rem;
        padding: 0.75rem 1.25rem;
        width: 100%;
    }
</style>

<!-- --- HEADER --- -->
<div class="premium-header animate-fade-up text-white flex justify-between items-center">
    <div>
        <span class="text-slate-400 font-bold text-xs tracking-widest uppercase mb-2 block">COMPTABILITÉ</span>
        <h1 class="text-4xl font-extrabold tracking-tight">Factures</h1>
    </div>
    <button onclick="openInvoiceModal()" class="bg-blue-600 text-white px-8 py-4 rounded-2xl font-bold shadow-xl hover:scale-105 transition-all">
        Nouvelle Facture
    </button>
</div>

<!-- --- GRID --- -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="invoicesGrid">
    @foreach($invoices as $inv)
    <div class="invoice-card p-8 flex flex-col" id="inv-{{ $inv->id }}">
        <div class="flex justify-between items-start mb-6">
            <div class="w-12 h-12 rounded-2xl bg-slate-50 text-slate-400 flex items-center justify-center text-xl">
                <i class="fas fa-file-invoice-dollar"></i>
            </div>
            <button onclick="deleteInvoice({{ $inv->id }})" class="text-slate-300 hover:text-rose-500 transition-colors"><i class="fas fa-trash-alt"></i></button>
        </div>

        <h3 class="font-black text-slate-800 text-lg mb-1">{{ $inv->invoice_number }}</h3>
        <p class="text-xs text-slate-400 font-bold uppercase mb-6">{{ $inv->patient->user->name }}</p>

        <div class="mt-auto flex justify-between items-end">
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Montant</p>
                <p class="text-2xl font-black text-blue-600">{{ number_format($inv->amount, 2) }} DT</p>
            </div>
            <span class="px-4 py-2 rounded-xl bg-amber-50 text-amber-600 text-[10px] font-black uppercase tracking-widest">
                {{ $inv->status }}
            </span>
        </div>
    </div>
    @endforeach
</div>

<!-- --- MODAL FACTURE --- -->
<x-premium-modal id="invModal" title="Facture" subtitle="Génération de frais" maxWidth="max-width-md">
    <form id="invForm" class="space-y-6">
        @csrf
        <div>
            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Sélectionner Patient</label>
            <select id="inv_patient_id" class="premium-input" required>
                @foreach($patients as $p) <option value="{{ $p->id }}">{{ $p->user->name }}</option> @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Montant (DT)</label>
            <input type="number" id="inv_amount" class="premium-input" step="0.01" required>
        </div>

        <div class="flex gap-4 pt-4">
            <button type="button" onclick="closeSpaModal('invModal')" class="flex-1 py-4 font-bold text-slate-400 bg-slate-100 rounded-2xl hover:bg-slate-200">Annuler</button>
            <button type="submit" class="flex-1 bg-blue-600 text-white font-bold rounded-2xl shadow-lg">Générer</button>
        </div>
    </form>
</x-premium-modal>

@endsection

@section('scripts')
<script>
    function openInvoiceModal() {
        document.getElementById('invForm').reset();
        
        // Handle pre-filling from URL params
        const urlParams = new URLSearchParams(window.location.search);
        if(urlParams.get('patient_id')) document.getElementById('inv_patient_id').value = urlParams.get('patient_id');
        if(urlParams.get('amount')) document.getElementById('inv_amount').value = urlParams.get('amount');
        
        showSpaModal('invModal');
    }

    // Auto-open modal if param is in URL
    window.addEventListener('DOMContentLoaded', () => {
        const urlParams = new URLSearchParams(window.location.search);
        const open = urlParams.get('open');
        if(open === 'new') openInvoiceModal();
    });

    document.getElementById('invForm').onsubmit = async (e) => {
        e.preventDefault();
        const data = {
            patient_id: document.getElementById('inv_patient_id').value,
            amount: document.getElementById('inv_amount').value,
        };

        const res = await fetchSpa('/invoices', { method: 'POST', body: JSON.stringify(data) });
        const result = await res.json();
        
        if(result.success) {
            toast(result.message);
            closeSpaModal('invModal');
            location.reload();
        }
    };

    async function deleteInvoice(id) {
        if(confirm('Supprimer cette facture ?')) {
            const res = await fetchSpa(`/invoices/${id}`, { method: 'DELETE' });
            const result = await res.json();
            if(result.success) { document.getElementById(`inv-${id}`).remove(); toast(result.message); }
        }
    }
</script>
@endsection
