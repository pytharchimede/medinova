@extends('layouts.app')

@section('content')

<div class="glass-card">

    <h4 class="mb-4">Création Nouveau Patient</h4>

    <form method="POST" action="{{ route('patients.store') }}">
        @csrf

        <div class="row g-3">

            <div class="col-md-6">
                <label>Prénom</label>
                <input type="text" name="firstname" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label>Nom</label>
                <input type="text" name="lastname" class="form-control" required>
            </div>

            <div class="col-md-4">
                <label>Genre</label>
                <select name="gender" class="form-control">
                    <option value="Homme">Homme</option>
                    <option value="Femme">Femme</option>
                </select>
            </div>

            <div class="col-md-4">
                <label>Téléphone</label>
                <input type="text" name="phone" class="form-control">
            </div>

            <div class="col-md-4">
                <label>Profession</label>
                <input type="text" name="profession" class="form-control">
            </div>

            <div class="col-md-6">
                <label>Lieu de Résidence</label>
                <input type="text" name="residence" class="form-control">
            </div>

            <div class="col-md-6">
                <label>Type d'entrée</label>
                <select name="entry_type" class="form-control" required>
                    <option value="consultation">Consultation Externe</option>
                    <option value="hospitalisation">Hospitalisation</option>
                </select>
            </div>

        </div>

        <div class="mt-4">
            <button class="btn btn-primary">
                Enregistrer Patient
            </button>
        </div>

    </form>

</div>

@endsection
