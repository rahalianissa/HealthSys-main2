<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Service;
use App\Notifications\SystemNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class SecretaryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:chef_medecine')->except(['dashboard', 'notifications', 'markAllNotifications', 'markNotificationRead']);
    }

    public function index()
    {
        $secretaries = User::where('role', 'secretaire')->with('service')->get();
        $services = Service::all();
        
        if (request()->ajax()) {
            return response()->json($secretaries);
        }

        return view('admin.secretaries.index', compact('secretaries', 'services'));
    }

    public function show(User $secretary)
    {
        if ($secretary->role != 'secretaire') abort(404);
        return response()->json($secretary->load('service'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'required',
            'service_id' => 'required|exists:services,id',
            'password' => 'required|min:6'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'secretaire',
            'phone' => $request->phone,
            'address' => $request->address,
            'birth_date' => $request->birth_date,
            'service_id' => $request->service_id,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Secrétaire ajoutée avec succès',
                'secretary' => $user->load('service')
            ]);
        }

        return redirect()->route('admin.secretaries.index');
    }

    public function update(Request $request, User $secretary)
    {
        if ($secretary->role != 'secretaire') abort(404);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $secretary->id,
            'phone' => 'required',
            'service_id' => 'required|exists:services,id',
        ]);

        $secretary->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'birth_date' => $request->birth_date,
            'service_id' => $request->service_id,
        ]);

        if ($request->filled('password')) {
            $secretary->update(['password' => Hash::make($request->password)]);
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Secrétaire mise à jour',
                'secretary' => $secretary->load('service')
            ]);
        }

        return redirect()->route('admin.secretaries.index');
    }

    public function destroy(User $secretary)
    {
        if ($secretary->role != 'secretaire') abort(404);
        $secretary->delete();

        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Secrétaire supprimée']);
        }

        return redirect()->route('admin.secretaries.index');
    }

    // --- AUTRES MÉTHODES ---
    public function dashboard() { return view('secretaire.dashboard'); }
    public function notifications() { return view('secretaire.notifications'); }
    public function markAllNotifications() { auth()->user()->unreadNotifications->markAsRead(); return back(); }
    public function markNotificationRead($id) { $n = auth()->user()->notifications()->find($id); if($n) $n->markAsRead(); return back(); }
}
