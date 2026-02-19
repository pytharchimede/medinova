@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h2 class="mb-4">Liste des Patients</h2>

    <a href="{{ route('patients.create') }}" class="btn btn-primary mb-3">
        Nouveau Patient
    </a>

    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>Code</th>
                <th>Nom</th>
                <th>Genre</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($patients as $patient)
            <tr>
                <td>{{ $patient->patient_code }}</td>
                <td>{{ $patient->lastname }} {{ $patient->firstname }}</td>
                <td>{{ $patient->gender }}</td>
                <td>
                    <a href="{{ route('patients.show', $patient->id) }}" class="btn btn-sm btn-primary">
                        Voir
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>

@endsection
