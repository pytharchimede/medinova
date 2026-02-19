@extends('layouts.app')

@section('content')

    <h2>Nouvelle Consultation</h2>

    <form method="POST" action="{{ route('consultations.store') }}">
        @csrf

        <input type="hidden" name="patient_id" value="{{ $patient->id }}">

        <div class="mb-3">
            <label>Symptôme</label>
            <select name="symptom" class="form-control">
                <option>Fièvre</option>
                <option>Douleur thoracique</option>
                <option>Toux</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Appareil concerné</label>
            <select name="organ_system" class="form-control">
                <option>Respiratoire</option>
                <option>Cardiovasculaire</option>
                <option>Digestif</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Examen clinique</label>
            <textarea name="exam_summary" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>Diagnostic</label>
            <textarea name="diagnosis" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>Traitement</label>
            <textarea name="treatment" class="form-control"></textarea>
        </div>

        <button class="btn btn-primary">Enregistrer</button>
    </form>

@endsection
