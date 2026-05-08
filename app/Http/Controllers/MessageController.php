<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Liste des messages pour l'utilisateur connecté
     * (Routes auto vers la secrétaire du service si applicable)
     */
    public function index()
    {
        $user = auth()->user();
        
        // Si c'est une secrétaire, elle voit les messages de son service
        if ($user->role === 'secretaire' && $user->service_id) {
            $messages = Message::where('service_id', $user->service_id)
                ->orWhere('receiver_id', $user->id)
                ->with('sender', 'service')
                ->latest()
                ->get();
        } else {
            // Sinon on voit ses propres messages (envoyés ou reçus)
            $messages = Message::where('sender_id', $user->id)
                ->orWhere('receiver_id', $user->id)
                ->with('sender', 'receiver', 'service')
                ->latest()
                ->get();
        }

        if (request()->ajax()) return response()->json($messages);

        $services = Service::all();
        return view('messages.index', compact('messages', 'services'));
    }

    /**
     * Envoyer une demande (Routage Automatique)
     */
    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'priority' => 'required|in:normal,urgent',
        ]);

        $message = Message::create([
            'sender_id' => auth()->id(),
            'service_id' => $request->service_id,
            'subject' => $request->subject,
            'message' => $request->message,
            'priority' => $request->priority,
            'status' => 'received',
            'is_read' => false,
        ]);

        // La logique de routage vers receiver_id (secrétaire) est gérée par Message::booted()

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Votre demande a été transmise au service ' . $message->service->nom,
                'data' => $message->load('service')
            ]);
        }

        return back()->with('success', 'Message envoyé');
    }

    public function show(Message $message)
    {
        // Marquer comme lu si le destinataire l'ouvre
        if ($message->receiver_id === auth()->id() || (auth()->user()->role === 'secretaire' && $message->service_id === auth()->user()->service_id)) {
            $message->markAsRead();
        }

        return response()->json($message->load('sender', 'service'));
    }

    public function destroy(Message $message)
    {
        // Seul l'expéditeur peut supprimer pour l'instant
        if ($message->sender_id !== auth()->id()) abort(403);
        
        $message->delete();
        return response()->json(['success' => true, 'message' => 'Message supprimé']);
    }
}
