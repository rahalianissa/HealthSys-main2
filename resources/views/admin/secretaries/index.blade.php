@extends('layouts.app')

@section('page_title', 'Gestion des Secrétaires')
@section('page_subtitle', 'Administration du personnel d\'accueil')

@section('content')

<!-- --- STYLE PRÉMIUM --- -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
    body { font-family: 'Plus Jakarta Sans', sans-serif; }

    .premium-card {
        background: white;
        border-radius: 2.5rem;
        border: 1px solid rgba(0,0,0,0.03);
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        overflow: hidden;
    }

    .premium-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 30px 60px -15px rgba(0,0,0,0.1);
    }

    .premium-header {
        background: linear-gradient(135deg, #03045E 0%, #0077B6 100%);
        border-radius: 2.5rem;
        padding: 3rem;
        margin-bottom: 3rem;
        position: relative;
        overflow: hidden;
    }

    .premium-header::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
        border-radius: 50%;
    }

    .secretary-avatar-circle {
        width: 70px;
        height: 70px;
        border-radius: 24px;
        background: linear-gradient(135deg, #F0F9FF 0%, #E0F2FE 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        font-weight: 800;
        color: #0369A1;
        box-shadow: 0 10px 20px rgba(0,0,0,0.05);
    }

    .premium-input {
        background: rgba(241, 245, 249, 0.5);
        border: 1px solid #E2E8F0;
        border-radius: 1.25rem;
        padding: 1rem 1.5rem;
        width: 100%;
        font-weight: 500;
        transition: all 0.3s;
    }

    .premium-input:focus {
        background: white;
        border-color: #0A84FF;
        box-shadow: 0 0 0 5px rgba(10, 132, 255, 0.1);
        outline: none;
    }

    .btn-premium-save {
        background: linear-gradient(135deg, #03045E 0%, #023E8A 100%);
        color: white;
        font-weight: 800;
        padding: 1rem;
        border-radius: 1.25rem;
        width: 100%;
        transition: all 0.3s;
        box-shadow: 0 10px 25px -5px rgba(3, 4, 94, 0.4);
    }
</style>

<!-- --- HEADER --- -->
<div class="premium-header animate-fade-up">
    <div class="flex justify-between items-center relative z-10">
        <div>
            <span class="text-blue-200 font-bold text-xs tracking-[0.3em] uppercase mb-2 block">ADMINISTRATION</span>
            <h1 class="text-white text-4xl font-extrabold tracking-tight">Secrétaires</h1>
        </div>
        <button onclick="openSecretaryModal()" class="bg-white text-slate-900 px-8 py-4 rounded-2xl font-bold text-sm hover:scale-105 transition-all shadow-2xl flex items-center gap-3">
            <i class="fas fa-user-plus text-blue-600"></i>
            Ajouter une secrétaire
        </button>
    </div>
</div>

<!-- --- GRID --- -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="secretariesGrid">
    @foreach($secretaries as $secretary)
    <div class="premium-card p-8 flex flex-col group" id="secretary-{{ $secretary->id }}">
        <div class="flex justify-between items-start mb-8">
            <div class="secretary-avatar-circle">
                {{ strtoupper(substr($secretary->name, 0, 1)) }}
            </div>
            <div class="flex gap-2">
                <button onclick="editSecretary({{ $secretary->id }})" class="p-3 text-slate-400 hover:text-amber-500 transition-colors"><i class="fas fa-edit"></i></button>
                <button onclick="deleteSecretary({{ $secretary->id }})" class="p-3 text-slate-400 hover:text-rose-500 transition-colors"><i class="fas fa-trash"></i></button>
            </div>
        </div>

        <h3 class="text-2xl font-extrabold text-slate-800 mb-1 sec-name">{{ $secretary->name }}</h3>
        <p class="text-blue-600 font-bold text-xs uppercase tracking-widest mb-6 sec-service">Service: {{ $secretary->service?->nom ?? 'Non assigné' }}</p>
        
        <div class="space-y-4">
            <div class="flex items-center gap-4 p-4 bg-slate-50 rounded-2xl border border-slate-100/50">
                <i class="fas fa-envelope text-slate-400"></i>
                <span class="text-sm font-semibold text-slate-600 truncate sec-email">{{ $secretary->email }}</span>
            </div>
            <div class="flex items-center gap-4 p-4 bg-slate-50 rounded-2xl border border-slate-100/50">
                <i class="fas fa-phone text-slate-400"></i>
                <span class="text-sm font-semibold text-slate-600 sec-phone">{{ $secretary->phone }}</span>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- --- SPA MODAL SECRÉTAIRE --- -->
<x-premium-modal id="secretaryModal" title="Profil Secrétaire" subtitle="Détails administratifs" maxWidth="max-width-lg">
    <form id="secretaryForm" class="space-y-6">
        @csrf
        <input type="hidden" id="sec_id_hidden">
        
        <div>
            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-3">Nom Complet</label>
            <input type="text" id="sec_name" class="premium-input" placeholder="Sarah Ben Ali" required>
        </div>
        
        <div>
            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-3">Email</label>
            <input type="email" id="sec_email" class="premium-input" placeholder="sarah@healthsys.com" required>
        </div>
        
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-3">Téléphone</label>
                <input type="text" id="sec_phone" class="premium-input" placeholder="+216 ..." required>
            </div>
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-3">Service Affecté</label>
                <select id="sec_service_id" class="premium-input">
                    @foreach($services as $s)
                        <option value="{{ $s->id }}">{{ $s->nom }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div id="sec_pass_section">
            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-3">Mot de Passe</label>
            <input type="password" id="sec_password" class="premium-input" placeholder="Min 6 caractères">
        </div>

        <div class="flex gap-4 pt-6">
            <button type="button" onclick="closeSpaModal('secretaryModal')" class="flex-1 py-4 font-bold text-slate-500 bg-slate-100 rounded-2xl hover:bg-slate-200 transition-all">Annuler</button>
            <button type="submit" class="flex-1 btn-premium-save">Enregistrer</button>
        </div>
    </form>
</x-premium-modal>

@endsection

@section('scripts')
<script>
    function openSecretaryModal(id = null) {
        const f = document.getElementById('secretaryForm');
        const passSec = document.getElementById('sec_pass_section');
        f.reset();
        document.getElementById('sec_id_hidden').value = '';
        passSec.style.display = 'block';

        if(id) {
            passSec.style.display = 'none';
            fetchSpa(`/admin/secretaries/${id}`).then(r => r.json()).then(d => {
                document.getElementById('sec_id_hidden').value = d.id;
                document.getElementById('sec_name').value = d.name;
                document.getElementById('sec_email').value = d.email;
                document.getElementById('sec_phone').value = d.phone;
                document.getElementById('sec_service_id').value = d.service_id;
            });
        }
        showSpaModal('secretaryModal');
    }

    document.getElementById('secretaryForm').onsubmit = async (e) => {
        e.preventDefault();
        const id = document.getElementById('sec_id_hidden').value;
        const method = id ? 'PUT' : 'POST';
        const url = id ? `/admin/secretaries/${id}` : '/admin/secretaries';

        const data = {
            name: document.getElementById('sec_name').value,
            email: document.getElementById('sec_email').value,
            phone: document.getElementById('sec_phone').value,
            service_id: document.getElementById('sec_service_id').value,
        };
        if(!id) data.password = document.getElementById('sec_password').value;

        const res = await fetchSpa(url, { method, body: JSON.stringify(data) });
        const result = await res.json();
        
        if(result.success) {
            toast(result.message);
            closeSpaModal('secretaryModal');
            if(!id) location.reload();
            else {
                const card = document.getElementById(`secretary-${id}`);
                card.querySelector('.sec-name').textContent = result.secretary.name;
                card.querySelector('.sec-email').textContent = result.secretary.email;
                card.querySelector('.sec-phone').textContent = result.secretary.phone;
                card.querySelector('.sec-service').textContent = `Service: ${result.secretary.service.nom}`;
            }
        }
    };

    async function deleteSecretary(id) {
        if(confirm('Supprimer cette secrétaire ?')) {
            const res = await fetchSpa(`/admin/secretaries/${id}`, { method: 'DELETE' });
            const result = await res.json();
            if(result.success) {
                document.getElementById(`secretary-${id}`).remove();
                toast(result.message);
            }
        }
    }

    function editSecretary(id) { openSecretaryModal(id); }
</script>
@endsection
