@extends('layouts.app')

@section('page_title', 'Messagerie & Demandes')
@section('page_subtitle', 'Système de communication intelligent par service')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
    body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }

    .premium-header {
        background: radial-gradient(circle at top right, #0f172a, #334155);
        border-radius: 2.5rem;
        padding: 3rem;
        margin-bottom: 3rem;
        color: white;
    }

    .msg-card {
        background: white;
        border-radius: 2rem;
        border: 1px solid rgba(0,0,0,0.03);
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        cursor: pointer;
    }

    .msg-card:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0,0,0,0.05); }

    .msg-card.unread { border-left: 6px solid #0A84FF; background: #f0f9ff; }

    .priority-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 0.75rem;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .priority-urgent { background: #fee2e2; color: #ef4444; }
    .priority-normal { background: #f1f5f9; color: #64748b; }

    .service-tag {
        background: #e0f2fe;
        color: #0369a1;
        padding: 0.2rem 0.6rem;
        border-radius: 0.5rem;
        font-size: 10px;
        font-weight: 800;
    }

    .premium-input {
        background: rgba(241, 245, 249, 0.5);
        border: 1px solid #E2E8F0;
        border-radius: 1.25rem;
        padding: 1rem 1.5rem;
        width: 100%;
        font-weight: 500;
    }
</style>

<!-- --- HEADER --- -->
<div class="premium-header animate-fade-up flex justify-between items-center">
    <div>
        <span class="text-blue-400 font-bold text-xs tracking-widest uppercase mb-2 block">COMMUNICATION</span>
        <h1 class="text-4xl font-extrabold tracking-tight">Messagerie</h1>
        <p class="text-slate-400 text-sm mt-2">Vos demandes sont automatiquement routées vers le service concerné.</p>
    </div>
    @if(auth()->user()->role === 'patient')
    <button onclick="showSpaModal('newMessageModal')" class="bg-blue-600 text-white px-8 py-4 rounded-2xl font-bold shadow-xl hover:bg-blue-700 transition-all">
        Nouvelle Demande
    </button>
    @endif
</div>

<!-- --- MESSAGES LIST --- -->
<div class="grid grid-cols-1 gap-4" id="messagesGrid">
    @forelse($messages as $msg)
    <div class="msg-card p-6 flex items-center justify-between {{ !$msg->is_read ? 'unread' : '' }}" onclick="viewMessage({{ $msg->id }})">
        <div class="flex items-center gap-6">
            <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400">
                <i class="fas {{ auth()->user()->role === 'secretaire' ? 'fa-user' : 'fa-headset' }}"></i>
            </div>
            <div>
                <div class="flex items-center gap-3 mb-1">
                    <h3 class="font-bold text-slate-800">{{ $msg->subject }}</h3>
                    <span class="service-tag">{{ $msg->service->nom }}</span>
                    <span class="priority-badge priority-{{ $msg->priority }}">{{ $msg->priority }}</span>
                </div>
                <p class="text-sm text-slate-500 line-clamp-1">
                    @if(auth()->user()->role === 'secretaire')
                        De: {{ $msg->sender->name }} • 
                    @endif
                    {{ Str::limit($msg->message, 100) }}
                </p>
            </div>
        </div>
        <div class="text-right">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ $msg->created_at->diffForHumans() }}</p>
            @if(!$msg->is_read)
                <span class="w-2 h-2 rounded-full bg-blue-500 inline-block mt-1"></span>
            @endif
        </div>
    </div>
    @empty
    <div class="bg-white rounded-[2.5rem] py-20 text-center border border-dashed border-slate-200">
        <i class="fas fa-envelope-open text-slate-200 text-5xl mb-6"></i>
        <h3 class="text-xl font-black text-slate-800">Aucun message</h3>
        <p class="text-slate-400 text-sm">Votre boîte de réception est vide.</p>
    </div>
    @endforelse
</div>

<!-- --- MODAL: NOUVEAU MESSAGE (PATIENT) --- -->
<x-premium-modal id="newMessageModal" title="Nouvelle Demande" subtitle="Transmise au secrétariat du service" maxWidth="max-width-lg">
    <form id="messageForm" class="space-y-6">
        @csrf
        <div>
            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Service Concerné</label>
            <select id="msg_service_id" class="premium-input" required>
                @foreach($services as $s) <option value="{{ $s->id }}">{{ $s->nom }}</option> @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Sujet</label>
            <input type="text" id="msg_subject" class="premium-input" placeholder="Ex: Question sur mon traitement" required>
        </div>
        <div>
            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Priorité</label>
            <div class="flex gap-4">
                <label class="flex-1 border border-slate-200 p-4 rounded-2xl flex items-center gap-3 cursor-pointer hover:bg-slate-50">
                    <input type="radio" name="priority" value="normal" checked>
                    <span class="text-sm font-bold text-slate-600">Normal</span>
                </label>
                <label class="flex-1 border border-slate-200 p-4 rounded-2xl flex items-center gap-3 cursor-pointer hover:bg-slate-50">
                    <input type="radio" name="priority" value="urgent">
                    <span class="text-sm font-bold text-slate-600 text-rose-500">Urgent</span>
                </label>
            </div>
        </div>
        <div>
            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Votre Message</label>
            <textarea id="msg_body" rows="5" class="premium-input" placeholder="Détaillez votre demande..." required></textarea>
        </div>

        <div class="flex gap-4 pt-4">
            <button type="button" onclick="closeSpaModal('newMessageModal')" class="flex-1 py-4 font-bold text-slate-400 bg-slate-100 rounded-2xl hover:bg-slate-200">Annuler</button>
            <button type="submit" class="flex-1 bg-slate-900 text-white font-bold rounded-2xl shadow-lg">Envoyer</button>
        </div>
    </form>
</x-premium-modal>

<!-- --- MODAL: VOIR MESSAGE --- -->
<x-premium-modal id="viewMessageModal" title="Détails du Message" subtitle="Communication interne" maxWidth="max-width-lg">
    <div class="space-y-8">
        <div class="flex justify-between items-start">
            <div>
                <h3 id="v_subject" class="text-2xl font-black text-slate-800">Sujet</h3>
                <div class="flex items-center gap-2 mt-2">
                    <span id="v_service" class="service-tag">Service</span>
                    <span id="v_sender" class="text-xs font-bold text-slate-400 uppercase">Expéditeur</span>
                </div>
            </div>
            <span id="v_priority" class="priority-badge">Priorité</span>
        </div>

        <div class="p-8 bg-slate-50 rounded-[2rem] text-slate-700 leading-relaxed italic" id="v_message">
            Contenu du message...
        </div>

        <div class="flex gap-4">
            <button type="button" onclick="closeSpaModal('viewMessageModal')" class="w-full py-4 font-bold text-slate-900 bg-slate-100 rounded-2xl hover:bg-slate-200">Fermer</button>
            @if(auth()->user()->role === 'secretaire')
                <button onclick="replyToMessage()" class="w-full py-4 font-bold text-white bg-blue-600 rounded-2xl shadow-lg">Répondre</button>
            @endif
        </div>
    </div>
</x-premium-modal>

@endsection

@section('scripts')
<script>
    document.getElementById('messageForm').onsubmit = async (e) => {
        e.preventDefault();
        const data = {
            service_id: document.getElementById('msg_service_id').value,
            subject: document.getElementById('msg_subject').value,
            message: document.getElementById('msg_body').value,
            priority: document.querySelector('input[name="priority"]:checked').value,
        };

        const res = await fetchSpa('/messages', { method: 'POST', body: JSON.stringify(data) });
        const result = await res.json();
        
        if(result.success) {
            toast(result.message);
            closeSpaModal('newMessageModal');
            setTimeout(() => location.reload(), 1000);
        }
    };

    async function viewMessage(id) {
        const res = await fetchSpa(`/messages/${id}`);
        const data = await res.json();
        
        document.getElementById('v_subject').textContent = data.subject;
        document.getElementById('v_service').textContent = data.service.nom;
        document.getElementById('v_sender').textContent = `De: ${data.sender.name}`;
        document.getElementById('v_message').textContent = data.message;
        document.getElementById('v_priority').textContent = data.priority;
        document.getElementById('v_priority').className = `priority-badge priority-${data.priority}`;
        
        showSpaModal('viewMessageModal');
    }

    function replyToMessage() {
        toast('Fonctionnalité de réponse bientôt disponible', 'info');
    }
</script>
@endsection
