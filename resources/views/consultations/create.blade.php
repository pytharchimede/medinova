@extends('layouts.app')

@section('content')

<div class="glass-card">

    <h4>Nouvelle Consultation</h4>

    <form method="POST" action="{{ route('consultations.store') }}">
        @csrf

        <!-- PATIENT -->
        <div class="mb-3">
            <label>Patient</label>
            <select name="patient_id" class="form-control" required>
                @foreach(\App\Models\Patient::all() as $patient)
                    <option value="{{ $patient->id }}">
                        {{ $patient->lastname }} {{ $patient->firstname }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- MOTIF -->
        <div class="mb-3">
            <label>Motif (Symptôme)</label>
            <input type="text" name="symptom" class="form-control" required>
        </div>

        <!-- APPAREIL -->
        <div class="mb-3">
            <label>Appareil Concerné</label>
            <select name="organ_system" class="form-control">
                <option>Respiratoire</option>
                <option>Cardiovasculaire</option>
                <option>Digestif</option>
                <option>Neurologique</option>
            </select>
        </div>

        <!-- EXAMEN -->
        <div class="mb-3">
            <label>Examen Clinique</label>
            <textarea name="exam_summary" class="form-control"></textarea>
        </div>

        <!-- DIAGNOSTIC -->
        <div class="mb-3">
            <label>Diagnostic</label>
            <textarea name="diagnosis" class="form-control"></textarea>
        </div>

        <!-- TRAITEMENT -->
        <div class="mb-3">
            <label>Traitement</label>
            <textarea name="treatment" class="form-control"></textarea>
        </div>

        <button class="btn btn-success">
            Enregistrer Consultation
        </button>

    </form>

</div>

@endsection
