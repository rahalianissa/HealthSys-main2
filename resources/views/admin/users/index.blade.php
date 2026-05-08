@extends('layouts.app')

@section('page_title', 'Utilisateurs')
@section('page_subtitle', 'Contrôle global des accès système')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
    body { font-family: 'Plus Jakarta Sans', sans-serif; }

    .premium-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 2.5rem;
        padding: 3rem;
        margin-bottom: 3rem;
    }

    .user-card {
        background: white;
        border-radius: 2rem;
        border: 1px solid rgba(0,0,0,0.03);
    }

    .role-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 2rem;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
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
        <span class="text-slate-500 font-bold text-xs tracking-widest uppercase mb-2 block">SÉCURITÉ & ACCÈS</span>
        <h1 class="text-4xl font-extrabold tracking-tight">Utilisateurs</h1>
    </div>
    <button onclick="openUserModal()" class="bg-blue-600 text-white px-8 py-4 rounded-2xl font-bold shadow-xl hover:scale-105 transition-all">
        Nouvel Utilisateur
    </button>
</div>

<!-- --- GRID --- -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6" id="usersGrid">
    @foreach($users as $user)
    <div class="user-card p-6 flex flex-col items-center text-center" id="user-{{ $user->id }}">
        <div class="w-20 h-20 rounded-3xl bg-slate-100 flex items-center justify-center text-3xl font-black text-slate-400 mb-4">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
        
        <h3 class="font-extrabold text-slate-800 mb-1 u-name">{{ $user->name }}</h3>
        <p class="text-xs text-slate-400 mb-4 u-email">{{ $user->email }}</p>
        
        <span class="role-badge mb-6 {{ $user->role == 'chef_medecine' ? 'bg-rose-50 text-rose-600' : 'bg-blue-50 text-blue-600' }}">
            {{ $user->role }}
        </span>

        <div class="flex gap-2 w-full mt-auto pt-4 border-t border-slate-50">
            <button onclick="editUser({{ $user->id }})" class="flex-1 py-2 text-slate-400 hover:text-blue-500 font-bold text-xs">ÉDITER</button>
            <button onclick="deleteUser({{ $user->id }})" class="flex-1 py-2 text-slate-400 hover:text-rose-500 font-bold text-xs">SUPPRIMER</button>
        </div>
    </div>
    @endforeach
</div>

<!-- --- MODAL UTILISATEUR --- -->
<x-premium-modal id="userModal" title="Utilisateur" subtitle="Configuration du compte" maxWidth="max-width-lg">
    <form id="userForm" class="space-y-6">
        @csrf
        <input type="hidden" id="u_id_hidden">
        
        <div>
            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Nom</label>
            <input type="text" id="u_name" class="premium-input" required>
        </div>
        <div>
            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Email</label>
            <input type="email" id="u_email" class="premium-input" required>
        </div>
        <div>
            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Rôle</label>
            <select id="u_role" class="premium-input">
                @foreach($roles as $val => $label) <option value="{{ $val }}">{{ $label }}</option> @endforeach
            </select>
        </div>
        <div id="u_pass_section">
            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Mot de passe</label>
            <input type="password" id="u_password" class="premium-input">
        </div>

        <div class="flex gap-4 pt-4">
            <button type="button" onclick="closeSpaModal('userModal')" class="flex-1 py-4 font-bold text-slate-400 bg-slate-100 rounded-2xl hover:bg-slate-200">Annuler</button>
            <button type="submit" class="flex-1 bg-slate-900 text-white font-bold rounded-2xl">Sauvegarder</button>
        </div>
    </form>
</x-premium-modal>

@endsection

@section('scripts')
<script>
    function openUserModal(id = null) {
        const f = document.getElementById('userForm');
        const passSec = document.getElementById('u_pass_section');
        f.reset();
        document.getElementById('u_id_hidden').value = '';
        passSec.style.display = 'block';

        if(id) {
            passSec.style.display = 'none';
            fetchSpa(`/admin/users/${id}`).then(r => r.json()).then(d => {
                document.getElementById('u_id_hidden').value = d.id;
                document.getElementById('u_name').value = d.name;
                document.getElementById('u_email').value = d.email;
                document.getElementById('u_role').value = d.role;
            });
        }
        showSpaModal('userModal');
    }

    document.getElementById('userForm').onsubmit = async (e) => {
        e.preventDefault();
        const id = document.getElementById('u_id_hidden').value;
        const method = id ? 'PUT' : 'POST';
        const url = id ? `/admin/users/${id}` : '/admin/users';

        const data = {
            name: document.getElementById('u_name').value,
            email: document.getElementById('u_email').value,
            role: document.getElementById('u_role').value,
        };
        if(!id) data.password = document.getElementById('u_password').value;

        const res = await fetchSpa(url, { method, body: JSON.stringify(data) });
        const result = await res.json();
        
        if(result.success) {
            toast(result.message);
            closeSpaModal('userModal');
            location.reload();
        }
    };

    async function deleteUser(id) {
        if(confirm('Supprimer cet utilisateur ?')) {
            const res = await fetchSpa(`/admin/users/${id}`, { method: 'DELETE' });
            const result = await res.json();
            if(result.success) { document.getElementById(`user-${id}`).remove(); toast(result.message); }
            else { toast(result.message, 'error'); }
        }
    }

    function editUser(id) { openUserModal(id); }
</script>
@endsection
