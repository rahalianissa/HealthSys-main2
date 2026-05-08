<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\User;
use App\Models\Specialite;
use App\Models\Service;
use App\Models\Appointment;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DoctorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:chef_medecine')->except([
            'index', 'show', 'myPatients', 'notifications', 
            'markAllNotifications', 'markNotificationRead', 'showPatient'
        ]);
    }

    public function index()
    {
        $doctors = Doctor::with(['user', 'service', 'appointments'])->latest()->get();
        $services = Service::all();
        $specialites = Specialite::all();
        
        if (request()->ajax()) return response()->json($doctors);

        return view('admin.doctors.index', compact('doctors', 'services', 'specialites'));
    }

    public function show(Doctor $doctor)
    {
        return response()->json($doctor->load(['user', 'service', 'appointments']));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'service_id' => 'required|exists:services,id',
            'specialty' => 'required',
            'registration_number' => 'required|unique:doctors',
            'consultation_fee' => 'required|numeric',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'doctor',
            'phone' => $request->phone,
            'service_id' => $request->service_id,
            'specialite_id' => $request->specialite_id,
        ]);

        $doctor = Doctor::create([
            'user_id' => $user->id,
            'service_id' => $request->service_id,
            'specialty' => $request->specialty,
            'registration_number' => $request->registration_number,
            'consultation_fee' => $request->consultation_fee,
        ]);

        if ($request->ajax()) return response()->json(['success' => true, 'message' => 'Médecin ajouté au service', 'doctor' => $doctor->load('user', 'service')]);
        return redirect()->route('admin.doctors.index');
    }

    public function update(Request $request, Doctor $doctor)
    {
        $doctor->user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'service_id' => $request->service_id,
            'specialite_id' => $request->specialite_id,
        ]);

        $doctor->update([
            'service_id' => $request->service_id,
            'specialty' => $request->specialty,
            'registration_number' => $request->registration_number,
            'consultation_fee' => $request->consultation_fee,
        ]);

        if ($request->ajax()) return response()->json(['success' => true, 'message' => 'Profil médecin mis à jour', 'doctor' => $doctor->load('user', 'service')]);
        return redirect()->route('admin.doctors.index');
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->user->delete();
        $doctor->delete();
        return response()->json(['success' => true, 'message' => 'Médecin supprimé']);
    }

    // ========== MÉTHODES EXISTANTES ==========
    public function myPatients() { /* ... non modifié ... */ }
    public function notifications() { /* ... non modifié ... */ }
    public function markAllNotifications() { /* ... non modifié ... */ }
    public function markNotificationRead($id) { /* ... non modifié ... */ }
    public function showPatient(Patient $patient) { /* ... non modifié ... */ }
}
