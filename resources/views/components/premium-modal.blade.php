<div id="{{ $id }}" class="modal-overlay fixed inset-0 z-[1000] flex items-center justify-center p-4 opacity-0 visibility-hidden transition-all duration-500 cubic-bezier(0.16, 1, 0.3, 1) bg-slate-900/40 backdrop-blur-xl">
    <div class="modal-card bg-white/80 backdrop-blur-2xl border border-white/50 w-full {{ $maxWidth ?? 'max-width-2xl' }} rounded-[2.5rem] shadow-2xl transform scale-95 translate-y-8 transition-all duration-500 cubic-bezier(0.16, 1, 0.3, 1) overflow-hidden">
        
        <!-- Modal Header -->
        <div class="px-10 py-8 border-b border-slate-100/50 flex justify-between items-center">
            <div>
                <h2 class="modal-title text-3xl font-black text-slate-800 tracking-tight">{{ $title ?? 'Modal Title' }}</h2>
                @if(isset($subtitle))
                    <p class="modal-subtitle text-slate-400 text-xs font-bold uppercase tracking-widest mt-1">{{ $subtitle }}</p>
                @endif
            </div>
            <button onclick="closeSpaModal('{{ $id }}')" class="w-12 h-12 rounded-full bg-slate-50 text-slate-400 hover:bg-rose-50 hover:text-rose-500 transition-all flex items-center justify-center group">
                <i class="fas fa-times group-hover:rotate-90 transition-transform"></i>
            </button>
        </div>
        
        <!-- Modal Body -->
        <div class="modal-body p-10 custom-scroll max-h-[75vh] overflow-y-auto">
            {{ $slot }}
        </div>
    </div>
</div>

<style>
    .modal-overlay.active { opacity: 1; visibility: visible; }
    .modal-overlay.active .modal-card { transform: scale(1) translateY(0); }
    .visibility-hidden { visibility: hidden; }
    
    .max-width-sm { max-width: 400px; }
    .max-width-md { max-width: 500px; }
    .max-width-lg { max-width: 600px; }
    .max-width-xl { max-width: 800px; }
    .max-width-2xl { max-width: 1000px; }
</style>
