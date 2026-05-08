@extends('layouts.app')

@section('page_title', 'Gestion des Patients')
@section('page_subtitle', 'Base de données des dossiers patients')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
    body { font-family: 'Plus Jakarta Sans', sans-serif; }

    .premium-header {
        background: linear-gradient(135deg, #023E8A 0%, #0077B6 100%);
        border-radius: 2.5rem;
        padding: 3rem;
        margin-bottom: 3rem;
        position: relative;
        overflow: hidden;
    }

    .premium-table-card {
        background: white;
        border-radius: 2.5rem;
        border: 1px solid rgba(0,0,0,0.03);
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(0,0,0,0.05);
    }

    .patient-row {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border-bottom: 1px solid #f1f5f9;
    }

    .patient-row:hover {
        background: #f8fafc;
        transform: scale(1.002);
    }

    .premium-input {
        background: rgba(241, 245, 249, 0.5);
        border: 1px solid #E2E8F0;
        border-radius: 1rem;
        padding: 0.75rem 1.25rem;
        width: 100%;
        font-weight: 500;
        transition: all 0.3s;
    }

    .premium-input:focus {
        background: white;
        border-color: #0A84FF;
        box-shadow: 0 0 0 4px rgba(10, 132, 255, 0.1);
        outline: none;
    }

    .btn-save {
        background: linear-gradient(135deg, #023E8A 0%, #0077B6 100%);
        color: white;
        font-weight: 800;
        padding: 0.75rem 1.5rem;
        border-radius: 1rem;
        box-shadow: 0 10px 20px rgba(2, 62, 138, 0.2);
    }
</style>

<!-- --- HEADER --- -->
<div class="premium-header animate-fade-up">
    <div class="flex justify-between items-center relative z-10">
        <div>
            <span class="text-blue-100 font-bold text-xs tracking-[0.3em] uppercase mb-2 block">REGISTRE DES PATIENTS</span>
            <h1 class="text-white text-4xl font-extrabold tracking-tight">Patients & Dossiers</h1>
        </div>
        <button onclick="openPatientModal()" class="bg-white text-blue-900 px-8 py-4 rounded-2xl font-bold text-sm hover:scale-105 transition-all shadow-2xl flex items-center gap-3">
            <i class="fas fa-plus-circle text-blue-500"></i>
            Nouveau Patient
        </button>
    </div>
</div>

<!-- --- TABLE --- -->
<div class="premium-table-card animate-fade-up">
    <div class="p-6 border-b border-slate-50 flex items-center gap-4">
        <div class="relative flex-1">
            <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input type="text" id="patientSearch" placeholder="Rechercher un patient (nom, tel, email)..." class="w-full bg-slate-50 border-none rounded-2xl py-3 pl-12 pr-4 text-sm font-semibold focus:ring-2 focus:ring-blue-500/20">
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50">
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Identité</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Contact</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Assurance</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Actions</th>
                </tr>
            </thead>
            <tbody id="patientsTableBody">
                @foreach($patients as $patient)
                <tr class="patient-row" id="patient-{{ $patient->id }}">
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-black text-xs">
                                {{ strtoupper(substr($patient->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="font-bold text-slate-800 p-name">{{ $patient->user->name }}</p>
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-tighter">ID #{{ $patient->id }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <p class="text-sm font-semibold text-slate-600 p-email">{{ $patient->user->email }}</p>
                        <p class="text-xs text-slate-400 p-phone">{{ $patient->user->phone }}</p>
                    </td>
                    <td class="px-8 py-6">
                        <span class="px-3 py-1 rounded-lg bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase tracking-widest">
                            {{ $patient->insurance_number ?? 'SANS ASSURANCE' }}
                        </span>
                    </td>
                    <td class="px-8 py-6">
                        <div class="flex gap-2">
                            <button onclick="editPatient({{ $patient->id }})" class="w-8 h-8 rounded-lg bg-slate-100 text-slate-400 hover:text-blue-500 transition-all flex items-center justify-center"><i class="fas fa-edit text-xs"></i></button>
                            <button onclick="deletePatient({{ $patient->id }})" class="w-8 h-8 rounded-lg bg-slate-100 text-slate-400 hover:text-rose-500 transition-all flex items-center justify-center"><i class="fas fa-trash text-xs"></i></button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- --- MODAL PATIENT --- -->
<x-premium-modal id="patientModal" title="Dossier Patient" subtitle="Informations administratives" maxWidth="max-width-xl">
    <form id="patientForm" class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @csrf
        <input type="hidden" id="p_id_hidden">
        
        <div>
            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Nom Complet</label>
            <input type="text" id="p_name" class="premium-input" required>
        </div>
        <div>
            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Email</label>
            <input type="email" id="p_email" class="premium-input" required>
        </div>
        <div>
            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Téléphone</label>
            <input type="text" id="p_phone" class="premium-input" required>
        </div>
        <div>
            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Date de Naissance</label>
            <input type="date" id="p_birth" class="premium-input" required>
        </div>
        <div>
            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">N° Assurance / CNAM</label>
            <input type="text" id="p_insurance" class="premium-input">
        </div>
        <div id="p_pass_section">
            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Mot de passe (init)</label>
            <input type="password" id="p_password" class="premium-input">
        </div>

        <div class="md:col-span-2 pt-4 flex gap-4">
            <button type="button" onclick="closeSpaModal('patientModal')" class="flex-1 py-4 font-bold text-slate-400 bg-slate-100 rounded-2xl hover:bg-slate-200">Annuler</button>
            <button type="submit" class="flex-1 btn-save">Enregistrer le dossier</button>
        </div>
    </form>
</x-premium-modal>

@endsection

@section('scripts')
<script>
    function openPatientModal(id = null) {
        const f = document.getElementById('patientForm');
        const passSec = document.getElementById('p_pass_section');
        f.reset();
        document.getElementById('p_id_hidden').value = '';
        passSec.style.display = 'block';

        if(id) {
            passSec.style.display = 'none';
            fetchSpa(`/secretaire/patients/${id}`).then(r => r.json()).then(d => {
                document.getElementById('p_id_hidden').value = d.id;
                document.getElementById('p_name').value = d.user.name;
                document.getElementById('p_email').value = d.user.email;
                document.getElementById('p_phone').value = d.user.phone;
                document.getElementById('p_birth').value = d.user.birth_date;
                document.getElementById('p_insurance').value = d.insurance_number;
            });
        }
        showSpaModal('patientModal');
    }

    document.getElementById('patientForm').onsubmit = async (e) => {
        e.preventDefault();
        const id = document.getElementById('p_id_hidden').value;
        const method = id ? 'PUT' : 'POST';
        const url = id ? `/secretaire/patients/${id}` : '/secretaire/patients';

        const data = {
            name: document.getElementById('p_name').value,
            email: document.getElementById('p_email').value,
            phone: document.getElementById('p_phone').value,
            birth_date: document.getElementById('p_birth').value,
            insurance_number: document.getElementById('p_insurance').value,
        };
        if(!id) data.password = document.getElementById('p_password').value;

        const res = await fetchSpa(url, { method, body: JSON.stringify(data) });
        const result = await res.json();
        
        if(result.success) {
            toast(result.message);
            closeSpaModal('patientModal');
            if(!id) location.reload();
            else {
                const row = document.getElementById(`patient-${id}`);
                row.querySelector('.p-name').textContent = result.patient.user.name;
                row.querySelector('.p-email').textContent = result.patient.user.email;
                row.querySelector('.p-phone').textContent = result.patient.user.phone;
            }
        }
    };

    async function deletePatient(id) {
        if(confirm('Supprimer définitivement ce patient ?')) {
            const res = await fetchSpa(`/secretaire/patients/${id}`, { method: 'DELETE' });
            const result = await res.json();
            if(result.success) {
                document.getElementById(`patient-${id}`).remove();
                toast(result.message);
            }
        }
    }

    function editPatient(id) { openPatientModal(id); }
</script>
@endsection
