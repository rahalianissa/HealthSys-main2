<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\User;
use App\Notifications\SystemNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $appointments = Appointment::with(['patient.user', 'doctor.user'])->orderBy('date_time', 'desc')->get();
        $patients = Patient::with('user')->get();
        $doctors = Doctor::with('user')->get();
        
        if (request()->ajax()) return response()->json($appointments);
        return view('appointments.index', compact('appointments', 'patients', 'doctors'));
    }

    public function show(Appointment $appointment)
    {
        $appointment->load(['patient.user', 'doctor.user']);
        
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json($appointment);
        }

        $role = auth()->user()->role;
        $routeName = 'dashboard';

        if ($role === 'secretaire' || $role === 'chef_medecine') {
            $routeName = 'secretaire.appointments.index';
        } elseif ($role === 'patient') {
            $routeName = 'patient.appointments';
        }

        return redirect()->route($routeName, ['open' => $appointment->id]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'date_time' => 'required|date',
            'type' => 'required',
        ]);

        $appointment = Appointment::create([
            'patient_id' => $validated['patient_id'],
            'doctor_id' => $validated['doctor_id'],
            'date_time' => $validated['date_time'],
            'status' => 'pending',
            'type' => $validated['type'],
            'reason' => $request->reason,
            'duration' => 30,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Rendez-vous créé',
                'appointment' => $appointment->load(['patient.user', 'doctor.user'])
            ]);
        }

        return redirect()->back();
    }

    public function update(Request $request, Appointment $appointment)
    {
        $appointment->update($request->only(['date_time', 'status', 'type', 'reason', 'notes']));

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Rendez-vous mis à jour',
                'appointment' => $appointment->load(['patient.user', 'doctor.user'])
            ]);
        }

        return redirect()->back();
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        if (request()->ajax()) return response()->json(['success' => true, 'message' => 'Rendez-vous supprimé']);
        return redirect()->back();
    }

    public function confirm($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->update(['status' => 'confirmed', 'confirmed_at' => now()]);
        
        if (request()->ajax()) return response()->json(['success' => true, 'message' => 'Rendez-vous confirmé', 'appointment' => $appointment->load(['patient.user', 'doctor.user'])]);
        return back();
    }

    // ========== PATIENT SPECIFIC (Keeping compatibility) ==========

    public function patientIndex()
    {
        $appointments = Appointment::where('patient_id', auth()->user()->patient->id)->with('doctor.user')->latest()->get();
        if (request()->ajax()) return response()->json($appointments);
        $doctors = Doctor::with('user')->get();
        return view('patient.appointments', compact('appointments', 'doctors'));
    }

    public function patientShow($id)
    {
        $appointment = Appointment::where('id', $id)->where('patient_id', auth()->user()->patient->id)->with('doctor.user')->firstOrFail();
        return response()->json($appointment);
    }
}
