@extends('layouts.app')

@section('content')

<div class="row g-4 mb-4">

    <div class="col-md-3">
        <div class="glass-card bg-danger text-white">
            <h3 id="urgentCount">0</h3>
            <small>Patients Urgents</small>
        </div>
    </div>

    <div class="col-md-3">
        <div class="glass-card bg-primary text-white">
            <h3 id="consultCount">0</h3>
            <small>Consultations Aujourd’hui</small>
        </div>
    </div>

    <div class="col-md-3">
        <div class="glass-card bg-success text-white">
            <h3 id="hospitalCount">0</h3>
            <small>Hospitalisations</small>
        </div>
    </div>

    <div class="col-md-3">
        <div class="glass-card text-white"
             style="background:linear-gradient(45deg,#7C3AED,#9333EA);">
            <h3 id="imagingCount">0</h3>
            <small>Imageries en attente</small>
        </div>
    </div>

</div>

<div class="row g-4">

    <div class="col-md-8">
        <div class="glass-card">
            <h5>Consultations Hebdomadaires</h5>
            <canvas id="weeklyChart"></canvas>
        </div>
    </div>

    <div class="col-md-4">
        <div class="glass-card">
            <h5>Répartition des Patients</h5>
            <canvas id="serviceChart"></canvas>
        </div>
    </div>

</div>

@endsection
