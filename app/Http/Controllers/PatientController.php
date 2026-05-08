<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\User;
use App\Notifications\SystemNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PatientController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $patients = Patient::with('user')->get();
        if (request()->ajax()) return response()->json($patients);
        return view('secretaire.patients.index', compact('patients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'required',
            'birth_date' => 'required|date',
            'password' => 'required|min:6'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'patient',
            'phone' => $request->phone,
            'address' => $request->address,
            'birth_date' => $request->birth_date,
        ]);

        $patient = Patient::create([
            'user_id' => $user->id,
            'insurance_number' => $request->insurance_number,
            'blood_type' => $request->blood_type,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Patient enregistré',
                'patient' => $patient->load('user')
            ]);
        }

        return redirect()->to('/secretaire/patients');
    }

    public function show(Patient $patient)
    {
        $patient->load(['user', 'appointments', 'consultations']);
        if (request()->ajax()) return response()->json($patient);
        return view('secretaire.patients.show', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $patient->user_id,
        ]);

        $patient->user->update($request->only(['name', 'email', 'phone', 'address', 'birth_date']));
        $patient->update($request->only(['insurance_number', 'blood_type', 'allergies']));

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Dossier patient mis à jour',
                'patient' => $patient->load('user')
            ]);
        }

        return redirect()->to('/secretaire/patients');
    }

    public function destroy(Patient $patient)
    {
        $patient->user->delete();
        $patient->delete();
        if (request()->ajax()) return response()->json(['success' => true, 'message' => 'Patient supprimé']);
        return redirect()->to('/secretaire/patients');
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        $patients = Patient::with('user')->whereHas('user', fn($q) => $q->where('name', 'like', "%{$query}%"))->limit(10)->get();
        return response()->json($patients);
    }

    public function markAllNotifications() { auth()->user()->unreadNotifications->markAsRead(); return back(); }
    public function markNotificationRead($id) { $n = auth()->user()->notifications()->find($id); if($n) $n->markAsRead(); return back(); }
}
