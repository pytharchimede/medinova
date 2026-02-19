<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Consultation;
use App\Models\Patient;
use App\Services\AI\DiagnosticService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    use AuthorizesRequests;

    public function __construct()
    {
        $this->middleware('permission:create consultations')->only(['create', 'store']);
    }


    public function create(Patient $patient)
    {
        $this->authorize('view', $patient);

        return view('consultations.create', compact('patient'));
    }

    public function store(Request $request)
    {
        $ai = new DiagnosticService();

        $aiResult = $ai->analyze(
            $request->symptom,
            $request->organ_system
        );

        Consultation::create([
            'hospital_id' => Auth::user()->hospital_id,
            'patient_id' => $request->patient_id,
            'doctor_id' => Auth::id(),
            'symptom' => $request->symptom,
            'organ_system' => $request->organ_system,
            'exam_summary' => $request->exam_summary,
            'ai_syndrome' => $aiResult,
            'diagnosis' => $request->diagnosis,
            'treatment' => $request->treatment,
        ]);

        return redirect()->route('patients.show', $request->patient_id);
    }
}
