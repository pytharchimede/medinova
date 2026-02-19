<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PatientController extends Controller
{
    use AuthorizesRequests;

    public function __construct()
    {
        $this->middleware('permission:view patients')->only(['index', 'show']);
        $this->middleware('permission:create patients')->only(['create', 'store']);
    }


    public function index(Patient $patient)
    {
        $this->authorize('view', $patient);

        return view('patients.show', compact('patient'));
    }

    public function show(Patient $patient)
    {
        $this->authorize('view', $patient);

        return view('patients.show', compact('patient'));
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'firstname' => 'required',
            'lastname' => 'required',
            'gender' => 'required',
            'entry_type' => 'required'
        ]);

        $code = 'CHU-' . now()->timestamp . rand(100, 999);

        Patient::create([
            'patient_code' => $code,
            'firstname' => $request->firstname,
            'lastname' => $request->lastname,
            'gender' => $request->gender,
            'phone' => $request->phone,
            'residence' => $request->residence,
            'profession' => $request->profession,
            'entry_type' => $request->entry_type,
            'hospital_id' => Auth::user()->hospital_id
        ]);

        return redirect()->route('patients.index')
            ->with('success', 'Patient enregistré');
    }
}
