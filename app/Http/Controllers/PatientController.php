<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PatientController extends Controller
{
    use AuthorizesRequests;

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
}
