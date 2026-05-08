@extends('layouts.app')

@section('page_title', 'Remboursements Mutuelle')
@section('page_subtitle', 'Suivi des créances auprès des mutuelles')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
    body { font-family: 'Plus Jakarta Sans', sans-serif; }

    .premium-header {
        background: linear-gradient(135deg, #065F46 0%, #059669 100%);
        border-radius: 2.5rem;
        padding: 3rem;
        margin-bottom: 3rem;
    }

    .claim-card {
        background: white;
        border-radius: 2rem;
        border: 1px solid rgba(0,0,0,0.03);
        transition: all 0.3s ease;
    }

    .claim-card:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0,0,0,0.05); }
</style>

<!-- --- HEADER --- -->
<div class="premium-header animate-fade-up text-white flex justify-between items-center">
    <div>
        <span class="text-emerald-200 font-bold text-xs tracking-widest uppercase mb-2 block">ASSURANCES</span>
        <h1 class="text-4xl font-extrabold tracking-tight">Créances Mutuelle</h1>
    </div>
    <a href="{{ route('invoices.index') }}" class="bg-white/20 backdrop-blur-md text-white px-6 py-3 rounded-2xl font-bold border border-white/20 hover:bg-white/30 transition-all">
        Retour Factures
    </a>
</div>

<!-- --- GRID --- -->
@if($claims->count() > 0)
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($claims as $claim)
    <div class="claim-card p-8 flex flex-col">
        <div class="flex justify-between items-start mb-6">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shadow-inner">
                <i class="fas fa-handshake"></i>
            </div>
            <span class="px-3 py-1 rounded-lg bg-amber-50 text-amber-600 text-[10px] font-black uppercase">En attente</span>
        </div>

        <h3 class="font-black text-slate-800 text-lg mb-1">{{ $claim->invoice_number }}</h3>
        <p class="text-xs text-slate-400 font-bold uppercase mb-6">{{ $claim->patient->user->name ?? 'Patient inconnu' }}</p>

        <div class="space-y-4 mb-8">
            <div class="flex justify-between items-center text-sm">
                <span class="text-slate-400 font-bold uppercase text-[10px]">Part Mutuelle</span>
                <span class="font-black text-emerald-600">{{ number_format($claim->mutuelle_amount, 2) }} DT</span>
            </div>
            <div class="h-px bg-slate-50"></div>
            <div class="flex justify-between items-center text-sm">
                <span class="text-slate-400 font-bold uppercase text-[10px]">Total Facture</span>
                <span class="font-bold text-slate-700">{{ number_format($claim->amount, 2) }} DT</span>
            </div>
        </div>

        <a href="{{ route('invoices.pay', ['invoice' => $claim->id, 'type' => 'mutuelle']) }}" class="w-full py-4 bg-slate-900 text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-slate-800 transition-all text-center">
            Enregistrer Paiement
        </a>
    </div>
    @endforeach
</div>
@else
<div class="bg-white rounded-[2.5rem] py-20 text-center border border-dashed border-slate-200">
    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
        <i class="fas fa-check-double text-slate-300 text-3xl"></i>
    </div>
    <h3 class="text-xl font-black text-slate-800">Tout est à jour</h3>
    <p class="text-slate-400 text-sm">Aucune créance mutuelle en attente de remboursement.</p>
</div>
@endif

@endsection
