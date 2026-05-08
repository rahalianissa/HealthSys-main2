@extends('layouts.app')

@section('page_title', 'Gestion des Rendez-vous')
@section('page_subtitle', 'Calendrier et planification des consultations')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
    body { font-family: 'Plus Jakarta Sans', sans-serif; }

    .premium-header {
        background: linear-gradient(135deg, #03045E 0%, #023E8A 100%);
        border-radius: 2.5rem;
        padding: 3rem;
        margin-bottom: 3rem;
    }

    .apt-card {
        background: white;
        border-radius: 2rem;
        border: 1px solid rgba(0,0,0,0.03);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .apt-card:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0,0,0,0.05); }

    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 0.75rem;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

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
        <span class="text-blue-300 font-bold text-xs tracking-widest uppercase mb-2 block">PLANIFICATION</span>
        <h1 class="text-4xl font-extrabold tracking-tight">Rendez-vous</h1>
    </div>
    <button onclick="openAppointmentModal()" class="bg-white text-blue-900 px-8 py-4 rounded-2xl font-bold shadow-xl hover:scale-105 transition-all">
        Nouveau RDV
    </button>
</div>

<!-- --- GRID --- -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="appointmentsGrid">
    @foreach($appointments as $apt)
    <div class="apt-card p-6 flex flex-col" id="apt-{{ $apt->id }}">
        <div class="flex justify-between items-start mb-4">
            <span class="status-badge {{ $apt->status == 'confirmed' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                {{ $apt->status }}
            </span>
            <div class="flex gap-2">
                <button onclick="editApt({{ $apt->id }})" class="text-slate-400 hover:text-blue-500"><i class="fas fa-edit"></i></button>
                <button onclick="deleteApt({{ $apt->id }})" class="text-slate-400 hover:text-rose-500"><i class="fas fa-trash"></i></button>
            </div>
        </div>

        <h3 class="font-black text-slate-800 text-lg mb-1">{{ $apt->patient->user->name }}</h3>
        <p class="text-xs text-slate-400 font-bold uppercase mb-4 italic">Dr. {{ $apt->doctor->user->name }}</p>

        <div class="space-y-3 mt-auto pt-4 border-t border-slate-50">
            <div class="flex items-center gap-3 text-sm font-bold text-slate-600">
                <i class="fas fa-calendar-alt text-blue-500"></i>
                {{ \Carbon\Carbon::parse($apt->date_time)->format('d M Y') }}
            </div>
            <div class="flex items-center gap-3 text-sm font-bold text-slate-600">
                <i class="fas fa-clock text-blue-500"></i>
                {{ \Carbon\Carbon::parse($apt->date_time)->format('H:i') }}
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- --- MODAL RDV --- -->
<x-premium-modal id="aptModal" title="Rendez-vous" subtitle="Planification de la visite" maxWidth="max-width-lg">
    <form id="aptForm" class="space-y-6">
        @csrf
        <input type="hidden" id="apt_id_hidden">
        
        <div>
            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Patient</label>
            <select id="apt_patient_id" class="premium-input" required>
                @foreach($patients as $p) <option value="{{ $p->id }}">{{ $p->user->name }}</option> @endforeach
            </select>
        </div>

        <div>
            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Médecin</label>
            <select id="apt_doctor_id" class="premium-input" required>
                @foreach($doctors as $d) <option value="{{ $d->id }}">Dr. {{ $d->user->name }}</option> @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Date & Heure</label>
                <input type="datetime-local" id="apt_date" class="premium-input" required>
            </div>
            <div>
                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Type</label>
                <select id="apt_type" class="premium-input">
                    <option value="general">Général</option>
                    <option value="follow-up">Suivi</option>
                    <option value="emergency">Urgence</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Motif</label>
            <textarea id="apt_reason" rows="3" class="premium-input"></textarea>
        </div>

        <div class="flex gap-4 pt-4">
            <button type="button" onclick="closeSpaModal('aptModal')" class="flex-1 py-4 font-bold text-slate-400 bg-slate-100 rounded-2xl hover:bg-slate-200">Annuler</button>
            <button type="submit" class="flex-1 bg-blue-600 text-white font-bold rounded-2xl shadow-lg">Confirmer</button>
        </div>
    </form>
</x-premium-modal>

@endsection

@section('scripts')
<script>
    function openAppointmentModal(id = null) {
        const f = document.getElementById('aptForm');
        f.reset();
        document.getElementById('apt_id_hidden').value = '';

        if(id) {
            const prefix = window.location.pathname.startsWith('/secretaire') ? '/secretaire' : '';
            fetchSpa(`${prefix}/appointments/${id}`).then(r => r.json()).then(d => {
                document.getElementById('apt_id_hidden').value = d.id;
                document.getElementById('apt_patient_id').value = d.patient_id;
                document.getElementById('apt_doctor_id').value = d.doctor_id;
                document.getElementById('apt_date').value = d.date_time.replace(' ', 'T').substring(0, 16);
                document.getElementById('apt_type').value = d.type;
                document.getElementById('apt_reason').value = d.reason;
            });
        }
        showSpaModal('aptModal');
    }

    // Auto-open modal if ID is in URL (for direct links)
    window.addEventListener('DOMContentLoaded', () => {
        const urlParams = new URLSearchParams(window.location.search);
        const openId = urlParams.get('open');
        if(openId) openAppointmentModal(openId);
    });

    document.getElementById('aptForm').onsubmit = async (e) => {
        e.preventDefault();
        const id = document.getElementById('apt_id_hidden').value;
        const method = id ? 'PUT' : 'POST';
        const prefix = window.location.pathname.startsWith('/secretaire') ? '/secretaire' : '';
        const url = id ? `${prefix}/appointments/${id}` : `${prefix}/appointments`;

        const data = {
            patient_id: document.getElementById('apt_patient_id').value,
            doctor_id: document.getElementById('apt_doctor_id').value,
            date_time: document.getElementById('apt_date').value,
            type: document.getElementById('apt_type').value,
            reason: document.getElementById('apt_reason').value,
        };

        const res = await fetchSpa(url, { method, body: JSON.stringify(data) });
        const result = await res.json();
        
        if(result.success) {
            toast(result.message);
            closeSpaModal('aptModal');
            location.reload(); // Complex date logic, reload is safer here for UI sync
        }
    };

    async function deleteApt(id) {
        if(confirm('Annuler ce RDV ?')) {
            const prefix = window.location.pathname.startsWith('/secretaire') ? '/secretaire' : '';
            const res = await fetchSpa(`${prefix}/appointments/${id}`, { method: 'DELETE' });
            const result = await res.json();
            if(result.success) { document.getElementById(`apt-${id}`).remove(); toast(result.message); }
        }
    }

    function editApt(id) { openAppointmentModal(id); }
</script>
@endsection
