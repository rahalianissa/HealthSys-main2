<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Specialite;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:chef_medecine');
    }

    public function index(Request $request)
    {
        $query = User::query();
        if ($request->role && $request->role != 'all') $query->where('role', $request->role);
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")->orWhere('email', 'like', "%{$request->search}%");
            });
        }
        $users = $query->latest()->get();
        
        if ($request->ajax()) return response()->json($users);
        
        $roles = ['patient' => 'Patient', 'doctor' => 'Médecin', 'secretaire' => 'Secrétaire', 'chef_medecine' => 'Chef de médecine'];
        $services = Service::all();
        $specialites = Specialite::all();

        return view('admin.users.index', compact('users', 'roles', 'services', 'specialites'));
    }

    public function show(User $user) { return response()->json($user->load(['patient', 'doctor', 'service', 'specialite'])); }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required', 'email' => 'required|unique:users', 'password' => 'required|min:6', 'role' => 'required']);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'phone' => $request->phone,
            'service_id' => $request->service_id,
            'specialite_id' => $request->specialite_id,
        ]);

        if ($request->role == 'patient') \App\Models\Patient::create(['user_id' => $user->id]);
        
        if ($request->ajax()) return response()->json(['success' => true, 'message' => 'Utilisateur créé', 'user' => $user]);
        return redirect()->route('admin.users.index');
    }

    public function update(Request $request, User $user)
    {
        $user->update($request->only(['name', 'email', 'role', 'phone', 'service_id', 'specialite_id']));
        if ($request->filled('password')) $user->update(['password' => Hash::make($request->password)]);

        if ($request->ajax()) return response()->json(['success' => true, 'message' => 'Utilisateur mis à jour', 'user' => $user]);
        return redirect()->route('admin.users.index');
    }

    public function destroy(User $user)
    {
        if ($user->id == auth()->id()) return response()->json(['success' => false, 'message' => 'Impossible de supprimer votre compte'], 403);
        $user->delete();
        if ($request->ajax()) return response()->json(['success' => true, 'message' => 'Utilisateur supprimé']);
        return redirect()->route('admin.users.index');
    }
}
