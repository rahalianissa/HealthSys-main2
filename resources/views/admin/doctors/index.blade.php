@extends('layouts.app')

@section('page_title', 'Gestion des médecins')
@section('page_subtitle', 'Interface dynamique du corps médical')

@section('content')

<!-- --- STYLE PRÉMIUM --- -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
    
    :root {
        --premium-blue: #0A84FF;
        --premium-bg: #f8fafc;
    }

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
        background: linear-gradient(135deg, #001D3D 0%, #003566 100%);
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
        background: radial-gradient(circle, rgba(10, 132, 255, 0.15) 0%, transparent 70%);
        border-radius: 50%;
    }

    .btn-spa-create {
        background: white;
        color: #001D3D;
        font-weight: 800;
        padding: 1rem 2.5rem;
        border-radius: 1.25rem;
        transition: all 0.3s;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .btn-spa-create:hover {
        transform: scale(1.05);
        box-shadow: 0 15px 40px rgba(0,0,0,0.2);
    }

    .doctor-avatar-circle {
        width: 80px;
        height: 80px;
        border-radius: 30px;
        background: linear-gradient(135deg, #E0F2FE 0%, #BAE6FD 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        font-weight: 800;
        color: #0369A1;
        border: 4px solid white;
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
        border-color: var(--premium-blue);
        box-shadow: 0 0 0 5px rgba(10, 132, 255, 0.1);
        outline: none;
    }

    .btn-premium-save {
        background: linear-gradient(135deg, #0A84FF 0%, #0056B3 100%);
        color: white;
        font-weight: 800;
        padding: 1rem;
        border-radius: 1.25rem;
        width: 100%;
        transition: all 0.3s;
        box-shadow: 0 10px 25px -5px rgba(10, 132, 255, 0.4);
    }

    .btn-premium-save:hover { transform: translateY(-2px); box-shadow: 0 15px 30px -5px rgba(10, 132, 255, 0.5); }
</style>

<!-- --- HEADER --- -->
<div class="premium-header animate-fade-up">
    <div class="flex justify-between items-center relative z-10">
        <div>
            <span class="text-blue-400 font-bold text-xs tracking-[0.3em] uppercase mb-2 block">DÉPARTEMENT MÉDICAL</span>
            <h1 class="text-white text-4xl font-extrabold tracking-tight">Médecins & Spécialistes</h1>
        </div>
        <button onclick="openDoctorModal()" class="btn-spa-create flex items-center gap-3">
            <i class="fas fa-user-md text-blue-500"></i>
            Ajouter un médecin
        </button>
    </div>
</div>

<!-- --- GRID --- -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="doctorsGrid">
    @foreach($doctors as $doctor)
    <div class="premium-card p-8 flex flex-col group" id="doctor-{{ $doctor->id }}">
        <div class="flex justify-between items-start mb-8">
            <div class="doctor-avatar-circle">
                {{ strtoupper(substr($doctor->user->name, 0, 1)) }}
            </div>
            <div class="flex gap-2">
                <button onclick="editDoctor({{ $doctor->id }})" class="w-10 h-10 rounded-xl bg-slate-50 text-slate-400 hover:text-amber-500 hover:bg-amber-50 transition-all flex items-center justify-center">
                    <i class="fas fa-edit"></i>
                </button>
                <button onclick="deleteDoctor({{ $doctor->id }})" class="w-10 h-10 rounded-xl bg-slate-50 text-slate-400 hover:text-rose-500 hover:bg-rose-50 transition-all flex items-center justify-center">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </div>
        </div>

        <h3 class="text-2xl font-extrabold text-slate-800 mb-1 doctor-name">Dr. {{ $doctor->user->name }}</h3>
        <p class="text-blue-500 font-bold text-xs uppercase tracking-widest mb-6 doctor-specialty">{{ $doctor->specialty }}</p>
        
        <div class="space-y-4 mb-8">
            <div class="flex items-center gap-4 p-4 bg-slate-50 rounded-2xl border border-slate-100/50">
                <div class="w-8 h-8 rounded-lg bg-white flex items-center justify-center text-slate-400 shadow-sm"><i class="fas fa-envelope text-xs"></i></div>
                <span class="text-sm font-semibold text-slate-600 truncate doctor-email">{{ $doctor->user->email }}</span>
            </div>
            <div class="flex items-center gap-4 p-4 bg-slate-50 rounded-2xl border border-slate-100/50">
                <div class="w-8 h-8 rounded-lg bg-white flex items-center justify-center text-slate-400 shadow-sm"><i class="fas fa-phone text-xs"></i></div>
                <span class="text-sm font-semibold text-slate-600 doctor-phone">{{ $doctor->user->phone }}</span>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 mt-auto">
            <div class="p-4 bg-blue-50 rounded-2xl border border-blue-100">
                <p class="text-[10px] font-black text-blue-400 uppercase tracking-widest mb-1">RDV</p>
                <p class="text-xl font-black text-blue-700">{{ $doctor->appointments->count() }}</p>
            </div>
            <div class="p-4 bg-emerald-50 rounded-2xl border border-emerald-100">
                <p class="text-[10px] font-black text-emerald-400 uppercase tracking-widest mb-1">Honoraires</p>
                <p class="text-xl font-black text-emerald-700">{{ number_format($doctor->consultation_fee, 0) }} DT</p>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- --- SPA MODAL MÉDECIN --- -->
<x-premium-modal id="doctorModal" title="Profil Médecin" subtitle="Informations du praticien" maxWidth="max-width-xl">
    <form id="doctorForm" class="grid grid-cols-1 md:grid-cols-2 gap-8">
        @csrf
        <input type="hidden" id="doctor_id_hidden">
        
        <!-- Section: Identité -->
        <div class="space-y-6">
            <h4 class="text-xs font-black text-slate-400 uppercase tracking-[0.3em]">Identité & Contact</h4>
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase mb-3">Nom Complet</label>
                <input type="text" id="doctor_name" class="premium-input" placeholder="Dr. Jean Dupont" required>
            </div>
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase mb-3">Email Professionnel</label>
                <input type="email" id="doctor_email" class="premium-input" placeholder="jean.dupont@healthsys.com" required>
            </div>
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase mb-3">Téléphone</label>
                <input type="text" id="doctor_phone" class="premium-input" placeholder="+216 55 555 555" required>
            </div>
            <div id="password_section">
                <label class="block text-xs font-black text-slate-500 uppercase mb-3">Mot de Passe</label>
                <input type="password" id="doctor_password" class="premium-input" placeholder="Min 6 caractères">
            </div>
        </div>

        <!-- Section: Professionnel -->
        <div class="space-y-6">
            <h4 class="text-xs font-black text-slate-400 uppercase tracking-[0.3em]">Expertise & Cabinet</h4>
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase mb-3">Service Principal</label>
                <select id="doctor_service_id" class="premium-input" required>
                    @foreach($services as $s)
                        <option value="{{ $s->id }}">{{ $s->nom }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase mb-3">Spécialité</label>
                <select id="doctor_specialty" class="premium-input">
                    @foreach($specialites as $spec)
                        <option value="{{ $spec->nom }}">{{ $spec->nom }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase mb-3">Matricule</label>
                <input type="text" id="doctor_reg" class="premium-input" placeholder="MED-12345" required>
            </div>
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase mb-3">Honoraires (DT)</label>
                <input type="number" id="doctor_fee" class="premium-input" placeholder="150" required>
            </div>
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase mb-3">Pôle Médical</label>
                <select id="doctor_specialite_id" class="premium-input">
                    @foreach($specialites as $spec)
                        <option value="{{ $spec->id }}">{{ $spec->nom }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="md:col-span-2 pt-6 flex gap-4">
            <button type="button" onclick="closeSpaModal('doctorModal')" class="flex-1 py-4 font-bold text-slate-500 bg-slate-100 rounded-2xl hover:bg-slate-200 transition-all">Annuler</button>
            <button type="submit" class="flex-1 btn-premium-save">Enregistrer le profil</button>
        </div>
    </form>
</x-premium-modal>

@endsection

@section('scripts')
<script>
    // --- LOGIQUE SPA MÉDECINS ---

    function openDoctorModal(id = null) {
        const f = document.getElementById('doctorForm');
        const passSection = document.getElementById('password_section');
        f.reset();
        document.getElementById('doctor_id_hidden').value = '';
        passSection.style.display = 'block';

        if (id) {
            passSection.style.display = 'none'; // Pas de changement de mot de passe ici par défaut
            fetchSpa(`/admin/doctors/${id}`).then(r => r.json()).then(d => {
                document.getElementById('doctor_id_hidden').value = d.id;
                document.getElementById('doctor_name').value = d.user.name;
                document.getElementById('doctor_email').value = d.user.email;
                document.getElementById('doctor_phone').value = d.user.phone || '';
                document.getElementById('doctor_service_id').value = d.service_id;
                document.getElementById('doctor_specialty').value = d.specialty;
                document.getElementById('doctor_reg').value = d.registration_number;
                document.getElementById('doctor_fee').value = d.consultation_fee;
                document.getElementById('doctor_specialite_id').value = d.user.specialite_id;
            });
        }
        showSpaModal('doctorModal');
    }

    document.getElementById('doctorForm').onsubmit = async (e) => {
        e.preventDefault();
        const id = document.getElementById('doctor_id_hidden').value;
        const method = id ? 'PUT' : 'POST';
        const url = id ? `/admin/doctors/${id}` : '/admin/doctors';

        const data = {
            name: document.getElementById('doctor_name').value,
            email: document.getElementById('doctor_email').value,
            phone: document.getElementById('doctor_phone').value,
            service_id: document.getElementById('doctor_service_id').value,
            specialty: document.getElementById('doctor_specialty').value,
            registration_number: document.getElementById('doctor_reg').value,
            consultation_fee: document.getElementById('doctor_fee').value,
            specialite_id: document.getElementById('doctor_specialite_id').value,
        };

        if(!id) data.password = document.getElementById('doctor_password').value;

        const res = await fetchSpa(url, {
            method,
            body: JSON.stringify(data)
        });

        const result = await res.json();
        if(result.success) {
            toast(result.message);
            closeSpaModal('doctorModal');
            if(!id) location.reload(); // Simple for new entries
            else {
                const card = document.getElementById(`doctor-${id}`);
                card.querySelector('.doctor-name').textContent = `Dr. ${result.doctor.user.name}`;
                card.querySelector('.doctor-specialty').textContent = result.doctor.specialty;
                card.querySelector('.doctor-email').textContent = result.doctor.user.email;
                card.querySelector('.doctor-phone').textContent = result.doctor.user.phone;
            }
        }
    };

    async function deleteDoctor(id) {
        if(confirm('Supprimer définitivement ce médecin ?')) {
            const res = await fetchSpa(`/admin/doctors/${id}`, { method: 'DELETE' });
            const result = await res.json();
            if(result.success) {
                document.getElementById(`doctor-${id}`).remove();
                toast(result.message);
            }
        }
    }

    function editDoctor(id) { openDoctorModal(id); }
</script>
@endsection
