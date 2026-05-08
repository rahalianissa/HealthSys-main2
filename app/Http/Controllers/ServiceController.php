<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:chef_medecine');
    }

    public function index()
    {
        $services = Service::with('specialites')->get();
        return view('admin.services.index', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255|unique:services',
            'description' => 'nullable|string',
        ]);

        $service = Service::create($request->all());

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Service ajouté avec succès',
                'service' => $service->load('specialites')
            ]);
        }

        return redirect()->route('admin.services.index')->with('success', 'Service ajouté');
    }

    public function show(Service $service)
    {
        if (request()->ajax()) {
            return response()->json($service);
        }
        return redirect()->route('admin.services.index');
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'nom' => 'required|string|max:255|unique:services,nom,' . $service->id,
            'description' => 'nullable|string',
        ]);

        $service->update($request->all());

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Service modifié avec succès',
                'service' => $service->load('specialites')
            ]);
        }

        return redirect()->route('admin.services.index')->with('success', 'Service modifié');
    }

    public function destroy(Service $service)
    {
        $service->delete();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Service supprimé avec succès'
            ]);
        }

        return redirect()->route('admin.services.index')->with('success', 'Service supprimé');
    }
}
