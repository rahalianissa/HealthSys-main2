<?php

namespace App\Http\Controllers;

use App\Models\Specialite;
use App\Models\Service;
use Illuminate\Http\Request;

class SpecialiteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:chef_medecine');
    }

    public function index()
    {
        return redirect()->route('admin.services.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255|unique:specialites',
            'description' => 'nullable|string',
            'service_id' => 'required|exists:services,id',
        ]);

        $specialite = Specialite::create($request->all());

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Spécialité ajoutée',
                'specialite' => $specialite,
                'service_id' => $request->service_id
            ]);
        }

        return redirect()->route('admin.services.index');
    }

    public function show(Specialite $specialite)
    {
        if (request()->ajax()) {
            return response()->json($specialite);
        }
        return redirect()->route('admin.services.index');
    }

    public function update(Request $request, Specialite $specialite)
    {
        $request->validate([
            'nom' => 'required|string|max:255|unique:specialites,nom,' . $specialite->id,
            'description' => 'nullable|string',
            'service_id' => 'required|exists:services,id',
        ]);

        $specialite->update($request->all());

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Spécialité modifiée',
                'specialite' => $specialite,
                'service_id' => $request->service_id
            ]);
        }

        return redirect()->route('admin.services.index');
    }

    public function destroy(Specialite $specialite)
    {
        $service_id = $specialite->service_id;
        $specialite->delete();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Spécialité supprimée',
                'service_id' => $service_id
            ]);
        }

        return redirect()->route('admin.services.index');
    }
}
