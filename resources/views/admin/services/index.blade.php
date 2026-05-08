@extends('layouts.app')

@section('page_title', 'Gestion des Services')
@section('page_subtitle', 'Configuration des pôles médicaux et spécialités')

@section('content')

<!-- --- STYLE PREMIUM SaaS --- -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');

    :root {
        --premium-indigo: #6366f1;
        --premium-blue: #0ea5e9;
        --glass-white: rgba(255, 255, 255, 0.8);
        --glass-border: rgba(255, 255, 255, 0.5);
    }

    body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }

    /* Header Style Widget */
    .dashboard-header {
        background: linear-gradient(135deg, #023E8A 0%, #03045E 100%);
        border-radius: 2.5rem;
        padding: 3rem;
        margin-bottom: 3rem;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,0.1);
    }

    /* Modal Glassmorphism */
    .modal-overlay {
        position: fixed;
        inset: 0;
        z-index: 1000;
        background: rgba(15, 23, 42, 0.4);
        backdrop-filter: blur(20px) saturate(180%);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        visibility: hidden;
        transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .modal-overlay.active { opacity: 1; visibility: visible; }

    .modal-card {
        background: var(--glass-white);
        backdrop-filter: blur(25px);
        border: 1px solid var(--glass-border);
        border-radius: 2.5rem;
        width: 100%;
        max-width: 550px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.2);
        transform: scale(0.95) translateY(20px);
        transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        overflow: hidden;
    }

    .modal-overlay.active .modal-card { transform: scale(1) translateY(0); }

    /* Premium Inputs */
    .input-group input, .input-group textarea {
        background: rgba(255,255,255,0.6);
        border: 1px solid rgba(0,0,0,0.05);
        border-radius: 1.25rem;
        padding: 1rem 1.5rem;
        width: 100%;
        transition: all 0.3s;
        font-weight: 500;
    }

    .input-group input:focus {
        background: #fff;
        border-color: var(--premium-blue);
        box-shadow: 0 0 0 5px rgba(14, 165, 233, 0.15);
        outline: none;
    }

    /* Buttons with Glow */
    .btn-gradient {
        background: linear-gradient(135deg, var(--premium-indigo), var(--premium-blue));
        color: white;
        font-weight: 700;
        padding: 1rem 2rem;
        border-radius: 1.25rem;
        transition: all 0.3s;
        box-shadow: 0 10px 20px -5px rgba(99, 102, 241, 0.4);
    }

    .btn-gradient:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 25px -5px rgba(99, 102, 241, 0.5);
    }

    /* Cards Style */
    .service-card {
        background: white;
        border-radius: 2.5rem;
        border: 1px solid rgba(0,0,0,0.03);
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .service-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 30px 60px -15px rgba(0,0,0,0.1);
    }
    
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>

<!-- --- HEADER --- -->
<div class="dashboard-header animate-fade-up">
    <div class="flex justify-between items-center relative z-10">
        <div>
            <span class="text-blue-400 font-bold text-xs tracking-[0.3em] uppercase mb-2 block">Administration Centrale</span>
            <h1 class="text-white text-4xl font-extrabold tracking-tight">Services & Unités</h1>
        </div>
        <button onclick="openServiceModal()" class="bg-white text-slate-900 px-8 py-4 rounded-2xl font-bold text-sm hover:scale-105 transition-all shadow-2xl flex items-center gap-3">
            <i class="fas fa-plus-circle text-blue-500"></i>
            Nouveau Service
        </button>
    </div>
</div>

<!-- --- GRID --- -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="servicesGrid">
    @foreach($services as $service)
    <div class="service-card p-8 flex flex-col" id="service-{{ $service->id }}">
        <div class="flex justify-between items-start mb-8">
            <div class="w-16 h-16 rounded-3xl bg-blue-50 text-blue-600 flex items-center justify-center text-2xl shadow-inner">
                <i class="fas fa-hospital-alt"></i>
            </div>
            <div class="flex gap-2">
                <button onclick="editService({{ $service->id }})" class="p-3 text-slate-400 hover:text-amber-500 transition-colors"><i class="fas fa-edit"></i></button>
                <button onclick="deleteService({{ $service->id }})" class="p-3 text-slate-400 hover:text-rose-500 transition-colors"><i class="fas fa-trash"></i></button>
            </div>
        </div>

        <h3 class="text-2xl font-extrabold text-slate-800 mb-2 service-name">{{ $service->nom }}</h3>
        <p class="text-slate-500 text-sm mb-8 flex-grow service-desc line-clamp-2">{{ $service->description ?? 'Aucune description disponible.' }}</p>

        <!-- Unités -->
        <div class="space-y-3 mb-8" id="specialties-list-{{ $service->id }}">
            @forelse($service->specialites as $specialite)
            <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl group/item" id="specialty-{{ $specialite->id }}">
                <span class="font-bold text-slate-700 text-sm specialty-name">{{ $specialite->nom }}</span>
                <div class="flex gap-1 opacity-0 group-hover/item:opacity-100 transition-opacity">
                    <button onclick="editSpecialty({{ $specialite->id }})" class="text-amber-500 p-1"><i class="fas fa-pencil-alt text-xs"></i></button>
                    <button onclick="deleteSpecialty({{ $specialite->id }})" class="text-rose-500 p-1"><i class="fas fa-times text-xs"></i></button>
                </div>
            </div>
            @empty
            <div class="empty-msg text-center py-4 bg-slate-50/50 rounded-2xl border border-dashed border-slate-200">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Aucune unité</p>
            </div>
            @endforelse
        </div>

        <button onclick="openSpecialtyModal({{ $service->id }})" class="w-full py-4 border-2 border-dashed border-slate-200 rounded-2xl text-slate-400 text-xs font-black uppercase tracking-widest hover:border-blue-300 hover:text-blue-500 hover:bg-blue-50 transition-all">
            + Ajouter une unité
        </button>
    </div>
    @endforeach
</div>

<!-- --- MODAL PREMIUM --- -->
<div id="masterModal" class="modal-overlay">
    <div class="modal-card">
        <div class="p-10 border-b border-slate-100 flex justify-between items-center">
            <div>
                <h2 id="modalTitle" class="text-3xl font-black text-slate-800 tracking-tight">Titre</h2>
                <p id="modalSubtitle" class="text-slate-400 text-xs font-bold uppercase tracking-widest mt-1">Sous-titre</p>
            </div>
            <button onclick="closeModal()" class="w-12 h-12 rounded-full bg-slate-50 text-slate-400 hover:bg-rose-50 hover:text-rose-500 transition-all flex items-center justify-center">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <form id="masterForm" class="p-10 space-y-8">
            @csrf
            <input type="hidden" id="target_id">
            <input type="hidden" id="parent_service_id">
            <input type="hidden" id="form_type"> <!-- 'service' or 'specialty' -->

            <div class="input-group">
                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-3">Dénomination</label>
                <input type="text" id="input_nom" placeholder="Saisir le nom..." required>
            </div>

            <div class="input-group">
                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-3">Description / Missions</label>
                <textarea id="input_description" rows="4" placeholder="Détails complémentaires..."></textarea>
            </div>

            <div class="flex gap-4 pt-4">
                <button type="button" onclick="closeModal()" class="flex-1 py-4 font-bold text-slate-500 bg-slate-100 rounded-2xl hover:bg-slate-200 transition-all">Annuler</button>
                <button type="submit" class="flex-1 btn-gradient">Confirmer</button>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
    const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // Notification Premium
    function toast(msg) {
        const el = document.createElement('div');
        el.className = "fixed bottom-10 right-10 bg-slate-900 text-white px-8 py-5 rounded-[2rem] shadow-2xl z-[2000] font-bold text-sm animate-fade-up border border-white/10 backdrop-blur-md";
        el.innerHTML = `<i class="fas fa-check-circle text-emerald-400 mr-3"></i> ${msg}`;
        document.body.appendChild(el);
        setTimeout(() => el.remove(), 4000);
    }

    // Modal Master Control
    function openModal(type, id = null, parentId = null) {
        const m = document.getElementById('masterModal');
        const f = document.getElementById('masterForm');
        f.reset();
        
        document.getElementById('form_type').value = type;
        document.getElementById('target_id').value = id;
        document.getElementById('parent_service_id').value = parentId;

        if(type === 'service') {
            document.getElementById('modalTitle').textContent = id ? "Éditer le Service" : "Nouveau Service";
            document.getElementById('modalSubtitle').textContent = "Configuration du pôle médical";
            if(id) fetch(`/admin/services/${id}`, { headers: {'X-Requested-With': 'XMLHttpRequest'} }).then(r => r.json()).then(d => {
                document.getElementById('input_nom').value = d.nom;
                document.getElementById('input_description').value = d.description || '';
            });
        } else {
            document.getElementById('modalTitle').textContent = id ? "Modifier l'Unité" : "Nouvelle Unité";
            document.getElementById('modalSubtitle').textContent = "Gestion de la spécialité";
            if(id) fetch(`/admin/specialites/${id}`, { headers: {'X-Requested-With': 'XMLHttpRequest'} }).then(r => r.json()).then(d => {
                document.getElementById('input_nom').value = d.nom;
                document.getElementById('input_description').value = d.description || '';
            });
        }
        
        m.classList.add('active');
    }

    function closeModal() { document.getElementById('masterModal').classList.remove('active'); }

    // Unified Submit
    document.getElementById('masterForm').onsubmit = async (e) => {
        e.preventDefault();
        const type = document.getElementById('form_type').value;
        const id = document.getElementById('target_id').value;
        const parentId = document.getElementById('parent_service_id').value;
        
        const url = type === 'service' 
            ? (id ? `/admin/services/${id}` : '/admin/services')
            : (id ? `/admin/specialites/${id}` : '/admin/specialites');
        
        const method = id ? 'PUT' : 'POST';
        const data = {
            nom: document.getElementById('input_nom').value,
            description: document.getElementById('input_description').value,
            service_id: parentId
        };

        const res = await fetch(url, {
            method,
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify(data)
        });

        const result = await res.json();
        if(result.success) {
            toast(result.message);
            closeModal();
            if(type === 'service' && !id) location.reload();
            else if(type === 'service') {
                const card = document.getElementById(`service-${id}`);
                card.querySelector('.service-name').textContent = result.service.nom;
                card.querySelector('.service-desc').textContent = result.service.description || 'Aucune description';
            } else {
                updateSpecialtyUI(result.service_id, result.specialite, id ? 'edit' : 'add');
            }
        }
    };

    function updateSpecialtyUI(sId, sp, mode) {
        const list = document.getElementById(`specialties-list-${sId}`);
        if(mode === 'add') {
            const empty = list.querySelector('.empty-msg');
            if(empty) empty.remove();
            list.insertAdjacentHTML('beforeend', `
                <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl group/item" id="specialty-${sp.id}">
                    <span class="font-bold text-slate-700 text-sm specialty-name">${sp.nom}</span>
                    <div class="flex gap-1 opacity-0 group-hover/item:opacity-100 transition-opacity">
                        <button onclick="editSpecialty(${sp.id})" class="text-amber-500 p-1"><i class="fas fa-pencil-alt text-xs"></i></button>
                        <button onclick="deleteSpecialty(${sp.id})" class="text-rose-500 p-1"><i class="fas fa-times text-xs"></i></button>
                    </div>
                </div>
            `);
        } else {
            document.getElementById(`specialty-${sp.id}`).querySelector('.specialty-name').textContent = sp.nom;
        }
    }

    // Helpers
    function editService(id) { openModal('service', id); }
    function openServiceModal() { openModal('service'); }
    function openSpecialtyModal(sId) { openModal('specialty', null, sId); }
    function editSpecialty(id) {
        const sId = document.getElementById(`specialty-${id}`).parentElement.id.replace('specialties-list-', '');
        openModal('specialty', id, sId);
    }

    async function deleteService(id) {
        if(confirm('Supprimer ce service ?')) {
            const r = await fetch(`/admin/services/${id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' } });
            const d = await r.json();
            if(d.success) { document.getElementById(`service-${id}`).remove(); toast(d.message); }
        }
    }

    async function deleteSpecialty(id) {
        if(confirm('Supprimer cette unité ?')) {
            const r = await fetch(`/admin/specialites/${id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' } });
            const d = await r.json();
            if(d.success) { document.getElementById(`specialty-${id}`).remove(); toast(d.message); }
        }
    }

    window.onclick = (e) => { if(e.target.id === 'masterModal') closeModal(); }
</script>
@endsection
