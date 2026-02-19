@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h2 class="mb-4">Fiche Patient</h2>

    <div class="card p-4">

        <p><strong>Code :</strong> {{ $patient->patient_code }}</p>
        <p><strong>Nom :</strong> {{ $patient->lastname }} {{ $patient->firstname }}</p>
        <p><strong>Genre :</strong> {{ $patient->gender }}</p>
        <p><strong>Téléphone :</strong> {{ $patient->phone }}</p>
        <p><strong>Profession :</strong> {{ $patient->profession }}</p>
        <p><strong>Résidence :</strong> {{ $patient->residence }}</p>

    </div>

    <div class="mt-4">
        <a href="{{ route('consultations.create', $patient->id) }}"
           class="btn btn-primary">
            🩺 Nouvelle Consultation
        </a>
    </div>

</div>

@endsection
