<?php

namespace App\Services\AI;

class DiagnosticService
{
    public function analyze($symptom, $organ)
    {
        if ($symptom === 'Fièvre' && $organ === 'Respiratoire') {
            return "Syndrome infectieux respiratoire probable";
        }

        if ($symptom === 'Douleur thoracique') {
            return "Syndrome coronarien suspect";
        }

        return "Analyse IA à confirmer par le médecin";
    }
}
